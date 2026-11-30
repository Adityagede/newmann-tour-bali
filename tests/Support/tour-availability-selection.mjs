import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { runInNewContext } from 'node:vm';

// Exercise the JavaScript rendered by Blade, without network access or a DOM library.
const components = JSON.parse(readFileSync(0, 'utf8'));
const dateA = '2026-10-20';
const dateB = '2026-10-22';

function deferred() {
    let resolve, reject;
    const promise = new Promise((yes, no) => { resolve = yes; reject = no; });
    return { promise, resolve, reject };
}

function setup() {
    const requests = [];
    const events = [];
    const ticks = [];
    let submissions = 0;
    let options;
    const context = {
        JSON, AbortController,
        CustomEvent: class { constructor(type, init = {}) { this.type = type; this.detail = init.detail; } },
        window: {
            dispatchEvent(event) {
                events.push(event);
                if (event.type === 'tour-availability-cleared') options.reset();
                if (event.type === 'tour-availability-updated') options.loadResult(event.detail);
            },
            setTimeout() {},
        },
        // Intentionally ignore AbortSignal: a late response must also be rejected
        // by request identity, even when cancellation cannot stop its completion.
        fetch(url, init) {
            const pending = deferred();
            requests.push({ ...pending, ...init, selection: JSON.parse(init.body) });
            return pending.promise;
        },
    };
    options = runInNewContext(`(${components.options})`, context);
    options.$nextTick = (callback) => ticks.push(callback);
    options.$refs = { reviewForm: { submit() { submissions++; } } };
    const panel = runInNewContext(`(${components.panel})`, context);
    panel.date = dateA;
    return { panel, options, requests, events, ticks, submissions: () => submissions };
}

function result(request) {
    return {
        selection: request.selection,
        options: [{ option_id: 1, is_default: true, starting_times: [{ value: '09:00' }], pricing: { estimated_total: 400000 } }],
    };
}

function respond(request) {
    request.resolve({ ok: true, text: async () => JSON.stringify(result(request)) });
}

let scenarios = 0;
async function scenario(name, test) {
    try { await test(); scenarios++; }
    catch (error) { error.message = `${name}: ${error.message}`; throw error; }
}

await scenario('changing date clears completed results and prevents queued Continue', async () => {
    const s = setup();
    const pending = s.panel.checkAvailability();
    respond(s.requests[0]); await pending;
    assert.equal(s.options.canContinue, true);
    s.options.handleOptionAction(s.options.selectedOption);
    s.panel.date = dateB; s.panel.resetResult();
    for (const tick of s.ticks) tick();
    assert.equal(s.panel.result, null);
    assert.equal(s.options.result, null);
    assert.equal(s.options.canContinue, false);
    assert.equal(s.submissions(), 0);
});

await scenario('changing date while waiting cannot revive old availability', async () => {
    const s = setup();
    const pending = s.panel.checkAvailability();
    s.panel.date = dateB; s.panel.resetResult();
    assert.equal(s.requests[0].signal.aborted, true);
    assert.equal(s.panel.loading, false);
    respond(s.requests[0]); await pending;
    assert.equal(s.panel.result, null);
    assert.equal(s.options.canContinue, false);
    assert.equal(s.events.filter(e => e.type === 'tour-availability-updated').length, 0);
});

for (const oldFirst of [true, false]) {
    await scenario(`overlapping requests, old response ${oldFirst ? 'first' : 'last'}`, async () => {
        const s = setup();
        const old = s.panel.checkAvailability();
        s.panel.date = dateB; s.panel.resetResult();
        const fresh = s.panel.checkAvailability();
        if (oldFirst) {
            respond(s.requests[0]); await old;
            assert.equal(s.panel.loading, true);
            assert.equal(s.panel.result, null);
            respond(s.requests[1]); await fresh;
        } else {
            respond(s.requests[1]); await fresh;
            respond(s.requests[0]); await old;
        }
        assert.equal(s.panel.result.selection.travel_date, dateB);
        assert.equal(s.options.result.selection.travel_date, dateB);
        assert.equal(s.options.canContinue, true);
        assert.equal(s.panel.loading, false);
    });
}

await scenario('changing A to B and back to A still rejects the original request', async () => {
    const s = setup();
    const old = s.panel.checkAvailability();
    s.panel.date = dateB; s.panel.resetResult();
    s.panel.date = dateA; s.panel.resetResult();
    const fresh = s.panel.checkAvailability();
    respond(s.requests[0]); await old;
    assert.equal(s.panel.result, null);
    assert.equal(s.panel.loading, true);
    respond(s.requests[1]); await fresh;
    assert.equal(s.panel.result.selection.travel_date, dateA);
});

await scenario('old network errors cannot overwrite a newer request', async () => {
    const s = setup();
    const old = s.panel.checkAvailability();
    s.panel.date = dateB; s.panel.resetResult();
    const fresh = s.panel.checkAvailability();
    s.requests[0].reject(new Error('Old network error')); await old;
    assert.equal(s.panel.error, '');
    assert.equal(s.panel.loading, true);
    respond(s.requests[1]); await fresh;
    assert.equal(s.options.result.selection.travel_date, dateB);
});

await scenario('changing date while the response body is pending', async () => {
    const s = setup();
    const pending = s.panel.checkAvailability();
    const body = deferred();
    s.requests[0].resolve({ ok: true, text: () => body.promise });
    await Promise.resolve();
    s.panel.date = dateB; s.panel.resetResult();
    body.resolve(JSON.stringify(result(s.requests[0]))); await pending;
    assert.equal(s.panel.result, null);
    assert.equal(s.options.canContinue, false);
});

await scenario('clearing date removes results and keeps retry available', async () => {
    const s = setup();
    const pending = s.panel.checkAvailability();
    respond(s.requests[0]); await pending;
    s.panel.date = ''; s.panel.resetResult(); await s.panel.checkAvailability();
    assert.equal(s.options.canContinue, false);
    assert.equal(s.requests.length, 1);
    assert.notEqual(s.panel.error, '');
    assert.equal(s.panel.loading, false);
});

await scenario('selection comparison also rejects input changed without an event', async () => {
    const s = setup();
    const pending = s.panel.checkAvailability();
    s.panel.date = dateB;
    respond(s.requests[0]); await pending;
    assert.equal(s.panel.result, null);
    assert.equal(s.options.canContinue, false);
});

await scenario('current errors remain visible and a retry can succeed', async () => {
    const s = setup();
    const failed = s.panel.checkAvailability();
    s.requests[0].reject(new Error('Test connection failure')); await failed;
    assert.equal(s.panel.error, 'Test connection failure');
    assert.equal(s.panel.loading, false);
    const retry = s.panel.checkAvailability();
    respond(s.requests[1]); await retry;
    assert.equal(s.panel.error, '');
    assert.equal(s.options.canContinue, true);
});

await scenario('component cleanup invalidates in-flight responses', async () => {
    const s = setup();
    const pending = s.panel.checkAvailability();
    s.panel.destroy();
    assert.equal(s.requests[0].signal.aborted, true);
    respond(s.requests[0]); await pending;
    assert.equal(s.panel.result, null);
});

process.stdout.write(JSON.stringify({ scenarios }));

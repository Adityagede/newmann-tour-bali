<div
    x-data="{
        expanded: false,
        close() {
            this.expanded = false;
            this.$refs.trigger.focus();
        },
        choose(code) {
            this.$store.currency.select(code).then((applied) => {
                if (applied && this.expanded) this.close();
            });
        }
    }"
    x-cloak
    @click.outside="expanded = false"
    @keydown.escape="if (expanded) { $event.stopPropagation(); close(); }"
    class="relative shrink-0"
>
    <button type="button"
        x-ref="trigger"
        @click="open = false; expanded = !expanded; if (expanded) $store.currency.loadRates()"
        :aria-expanded="expanded.toString()"
        aria-controls="displayCurrencies"
        class="inline-flex min-h-11 items-center gap-1.5 whitespace-nowrap rounded-full border border-white/20 bg-white/8 px-2.5 text-xs font-semibold tabular-nums text-white transition-colors hover:border-newman-gold/60 hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-gold"
        :class="expanded && 'border-newman-gold/60 bg-white/15'"
    >
        <span class="sr-only">{{ __('navigation.currency') }}</span>
        <span x-text="$store.currency.label">Rp IDR</span>
        <svg aria-hidden="true" viewBox="0 0 20 20" fill="none"
            class="size-3 text-newman-gold motion-safe:transition-transform" :class="expanded && 'rotate-180'">
            <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <div id="displayCurrencies" x-show="expanded" role="group" aria-label="{{ __('navigation.currency') }}"
        x-transition:enter="motion-safe:transition motion-safe:duration-150 motion-safe:ease-out"
        x-transition:enter-start="-translate-y-1 scale-95 opacity-0"
        x-transition:enter-end="translate-y-0 scale-100 opacity-100"
        x-transition:leave="motion-safe:transition motion-safe:duration-100 motion-safe:ease-in"
        x-transition:leave-start="translate-y-0 scale-100 opacity-100"
        x-transition:leave-end="-translate-y-1 scale-95 opacity-0"
        class="absolute right-0 top-full z-10 mt-2 w-32 origin-top-right rounded-xl border border-white/15 bg-newman-navy/95 p-1 shadow-lg shadow-black/25 backdrop-blur-xl"
    >
        @foreach (config('tour.display_currencies') as $code => $symbol)
            <button type="button"
                @click="choose(@js($code))"
                :aria-pressed="($store.currency.active === @js($code)).toString()"
                class="grid min-h-10 w-full grid-cols-[1.75rem_1fr_0.875rem] items-center gap-1 rounded-lg px-2.5 text-left text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-newman-gold"
                :class="$store.currency.active === @js($code) ? 'bg-newman-gold/15 text-newman-gold' : 'text-white/85 hover:bg-white/10 hover:text-white'"
            >
                <span aria-hidden="true">{{ $symbol }}</span>
                <span>{{ $code }}</span>
                <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" class="size-3.5"
                    x-show="$store.currency.active === @js($code)">
                    <path d="m3.5 8 3 3 6-6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        @endforeach

        <div role="status" class="px-2 text-[11px] leading-4 text-white/70">
            <p x-show="$store.currency.status === 'loading'" class="py-1.5">{{ __('navigation.currency_loading') }}</p>
            <p x-show="$store.currency.status === 'unavailable'" class="py-1.5">{{ __('navigation.currency_unavailable') }}</p>
        </div>
    </div>
</div>

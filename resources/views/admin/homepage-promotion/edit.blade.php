@extends('admin.layouts.app', ['title' => 'Homepage Promotion | Newman Admin'])

@section('content')
    <h1 class="text-3xl font-semibold tracking-tight text-newman-navy sm:text-4xl">Homepage Promotion</h1>

    <form method="POST" action="{{ route('admin.homepage-promotion.update') }}"
        class="mt-6 space-y-6 border border-newman-navy/10 bg-white p-5 sm:p-6">
        @csrf
        @method('PATCH')

        <div>
            <input type="hidden" name="enabled" value="0">
            <label class="flex items-center gap-3 text-sm font-semibold">
                <input type="checkbox" name="enabled" value="1" @checked(old('enabled', $enabled))
                    class="h-4 w-4 accent-newman-navy" aria-describedby="homepage-promotion-help">
                Show the strongest active discount on the homepage
            </label>
            <p id="homepage-promotion-help" class="mt-2 text-sm text-gray-600">
                The offer is selected automatically from published tour cards by adult savings percentage. If tied, the larger saving in IDR wins. Change offer amounts or dates under the tour option's Discounts page.
            </p>
            @error('enabled')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="min-h-11 rounded-lg bg-newman-navy px-5 py-2 text-sm font-semibold text-white hover:bg-newman-blue">
            Save promotion
        </button>
    </form>

    <div class="mt-6 space-y-3">
        <h2 class="text-xl font-semibold">Current offer preview</h2>
        @if ($offer)
            <x-homepage-promotion :offer="$offer" :preview="true" />
        @elseif ($enabled)
            <p class="text-sm text-gray-700">The promotion will appear when a published tour card has an active adult offer.</p>
        @else
            <p class="text-sm text-gray-700">The promotion is turned off.</p>
        @endif
    </div>
@endsection

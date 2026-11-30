@extends('admin.layouts.app', ['title' => 'Homepage Promotion | Newman Admin'])

@section('content')
    <h1 class="text-3xl font-semibold tracking-tight text-newman-navy sm:text-4xl">Homepage Promotion</h1>

    <form method="POST" action="{{ route('admin.homepage-promotion.update') }}"
        class="mt-6 space-y-6 border border-newman-navy/10 bg-white p-5 sm:p-6">
        @csrf
        @method('PATCH')

        <div>
            <label for="tour_package_id" class="block text-sm font-semibold">Published tour package</label>
            <select name="tour_package_id" id="tour_package_id" class="booking-input booking-select mt-2 w-full sm:max-w-md" aria-describedby="homepage-promotion-help">
                <option value="">Select a package</option>
                @foreach ($tourPackages as $package)
                    <option value="{{ $package->id }}" @selected((string) old('tour_package_id', $settings['tour_package_id']) === (string) $package->id)>
                        {{ $package->title }}
                    </option>
                @endforeach
            </select>
            <p id="homepage-promotion-help" class="mt-2 text-sm text-gray-600">
                The pop-up uses the same photo and adult offer as the tour card. Manage the amount and dates under the tour option's Discounts page.
            </p>
            @error('tour_package_id')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <input type="hidden" name="enabled" value="0">
        <label class="flex items-center gap-3 text-sm font-semibold">
            <input type="checkbox" name="enabled" value="1" @checked(old('enabled', $settings['enabled']))
                class="h-4 w-4 accent-newman-navy">
            Show once per browsing session on the homepage while the offer is active
        </label>
        @error('enabled')
            <p class="text-sm text-red-700">{{ $message }}</p>
        @enderror

        <button type="submit" class="min-h-11 rounded-lg bg-newman-navy px-5 py-2 text-sm font-semibold text-white hover:bg-newman-blue">
            Save promotion
        </button>
    </form>

    <div class="mt-6 space-y-3">
        <h2 class="text-xl font-semibold">Saved pop-up preview</h2>
        @if ($banner)
            <x-homepage-promotion :banner="$banner" :preview="true" />
        @elseif ($settings['enabled'] && $settings['tour_package_id'])
            <p class="text-sm text-gray-700">Hidden until the selected published package has an active adult offer on its tour card.</p>
        @else
            <p class="text-sm text-gray-700">The pop-up is currently hidden on the homepage.</p>
        @endif
    </div>
@endsection

@props(['photos'])

<details class="group border-t border-white/10 py-2 text-sm text-white/80">
    <summary class="flex min-h-11 w-fit cursor-pointer items-center gap-2 font-semibold hover:text-newman-gold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-newman-gold">
        {{ __('destinations.photo_credits') }}
        <span aria-hidden="true" class="text-newman-gold group-open:rotate-45">+</span>
    </summary>
    <ul class="space-y-2 pb-4 leading-relaxed">
        @foreach ($photos as $photo)
            <li>
                <span class="font-semibold text-white">{{ $photo['label'] }}</span>
                <span aria-hidden="true"> · </span>
                <x-destination-photo-attribution :credit="$photo['credit']" />
            </li>
        @endforeach
    </ul>
</details>

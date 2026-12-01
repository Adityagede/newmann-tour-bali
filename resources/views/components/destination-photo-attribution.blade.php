@props(['credit'])

<a href="{{ $credit['source'] }}" class="font-medium underline underline-offset-2 hover:decoration-newman-gold">{{ $credit['author'] }}</a>
<span aria-hidden="true"> · </span>
<a href="https://creativecommons.org/licenses/{{ $credit['license'] }}/" class="underline underline-offset-2 hover:decoration-newman-gold">CC {{ strtoupper(str_replace('/', ' ', $credit['license'])) }}</a>
<span> · {{ __('destinations.image_crop') }}</span>

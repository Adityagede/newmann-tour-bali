@props(['promotion'])

@if (in_array($promotion['discount_type'], ['fixed', 'fixed_amount', 'amount'], true))
    {{ __('Save') }} <x-tour-price :amount="$promotion['saving_adult']" :text="$promotion['saving_adult_text']" />
@else
    {{ \App\Http\Middleware\SetLocale::text($promotion['label']) }}
@endif

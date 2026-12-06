<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SubmitTourBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => is_string(
                $this->input('full_name')
            )
                ? trim(
                    (string) $this->input(
                        'full_name'
                    )
                )
                : null,

            'whatsapp' => is_string(
                $this->input('whatsapp')
            )
                ? trim(
                    (string) $this->input(
                        'whatsapp'
                    )
                )
                : null,

            'email' => is_string(
                $this->input('email')
            )
                ? trim(
                    (string) $this->input(
                        'email'
                    )
                )
                : null,

            'pickup_address' => is_string(
                $this->input(
                    'pickup_address'
                )
            )
                ? trim(
                    (string) $this->input(
                        'pickup_address'
                    )
                )
                : null,

            'special_requests' => is_string(
                $this->input(
                    'special_requests'
                )
            )
                ? trim(
                    (string) $this->input(
                        'special_requests'
                    )
                )
                : null,
        ]);
    }

    public function rules(): array
    {
        $inline = $this->boolean('inline_booking');

        return [
            'inline_booking' => ['sometimes', 'boolean'],
            'submission_token' => ['nullable', 'uuid'],
            'full_name' => [
                'required',
                'string',
                'min:2',
                'max:180',
            ],

            'whatsapp' => [
                'required',
                'string',
                'max:50',
                'regex:/^\+?[0-9\s().-]{7,25}$/',
            ],

            'email' => [
                Rule::requiredIf($inline),
                'nullable',
                'email:rfc',
                'max:180',
            ],

            'country' => [Rule::excludeIf(! $inline), 'nullable', 'string', 'max:80'],

            'pickup_address' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],

            'special_requests' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'agreement' => [
                Rule::excludeIf($inline),
                'required',
                'accepted',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'whatsapp.regex' =>
                __('Enter a valid WhatsApp number.'),

            'agreement.accepted' =>
                __('Please confirm that the trip details are correct.'),
        ];
    }

    public function attributes(): array
    {
        return [
            'full_name' => __('full name'),
            'whatsapp' => __('WhatsApp number'),
            'pickup_address' =>
                __('pickup location'),

            'special_requests' =>
                __('special requests'),

            'agreement' =>
                __('trip detail confirmation'),
        ];
    }

    public function getRedirectUrl(): string
    {
        $review = $this->session()->get('tour_review_selection');
        $slug = $this->route('slug');
        if (($review['inline_booking'] ?? false)
            && ! ($review['is_preview'] ?? false)
            && ($review['tour']['slug'] ?? null) === $slug) {
            return route('tours.detail', ['slug' => $slug, 'booking' => 'details'])
                .'#tour-booking-panel-'.(int) $review['tour']['id'];
        }

        return parent::getRedirectUrl();
    }
}

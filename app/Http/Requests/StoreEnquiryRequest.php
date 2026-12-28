<?php

namespace App\Http\Requests;

use App\Services\Recaptcha;
use App\Support\Consent;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Rules shared by every enquiry form (<x-enquiry-form>). */
class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Return to the form that was sent, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        $uid = preg_replace('/[^a-z0-9-]/i', '', (string) $this->input('uid'));

        return strtok(parent::getRedirectUrl(), '#').($uid ? "#{$uid}-form" : '');
    }

    protected function prepareForValidation(): void
    {
        // Strip markup and control characters; line breaks are kept in the free text.
        $clean = [];
        foreach (['uid', 'form_name', 'first_name', 'last_name', 'email', 'phone', 'special_request', 'page_url'] as $field) {
            if (is_string($value = $this->input($field))) {
                $value = preg_replace('/[^\P{C}\n\t]/u', '', strip_tags($value)) ?? '';
                $clean[$field] = $value = trim($value);
            }
        }

        $this->merge($clean);
    }

    public function rules(): array
    {
        $count = ['nullable', Rule::in([...array_map('strval', range(1, 20)), '21+'])];

        return [
            'uid' => ['required', 'alpha_dash', 'max:40'],
            'form_name' => ['required', 'string', 'max:120'],
            'first_name' => ['required', 'string', 'max:80', 'not_regex:/https?:|www\./i'],
            'last_name' => ['required', 'string', 'max:80', 'not_regex:/https?:|www\./i'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'country_code' => ['required', Rule::in(array_keys(config('site.country_codes')))],
            'phone' => ['required', 'string', 'max:30'],
            'travel_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time_of_year' => ['nullable', Rule::in(config('site.seasons'))],
            'group_size' => $count,
            'nights' => $count,
            'second_quote' => ['nullable', Rule::in(config('site.second_quote_options'))],
            'special_request' => ['nullable', 'string', 'max:3000'],
            'package_id' => ['nullable', 'integer'],
            'quiz' => ['nullable', 'array', 'max:40'],
            'quiz.*' => ['nullable', 'string', 'max:150'],
            'page_url' => ['nullable', 'string', 'max:500'],
            'consent' => ['accepted'],
            'consent_version' => ['required', Rule::in([Consent::VERSION])],
        ];
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Please tick the box to agree before sending.',
            'consent_version.*' => 'Our consent wording has changed. Please read it, tick the box and send again.',
            'first_name.not_regex' => 'Please enter your name without web addresses.',
            'last_name.not_regex' => 'Please enter your name without web addresses.',
            'travel_date.required' => 'Please choose your preferred travel date.',
            'travel_date.date_format' => 'Please choose a valid travel date.',
            'travel_date.after_or_equal' => 'Choose today or a later date.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if (! $validator->errors()->hasAny(['phone', 'country_code']) && ! $this->e164()) {
                    $validator->errors()->add('phone', 'Please use a correct phone number.');
                }
            },
            // Checked last: a token can be verified only once, so do not spend it on an invalid form.
            function (Validator $validator) {
                if ($validator->errors()->isEmpty() && ! app(Recaptcha::class)->verify($this->input('g-recaptcha-response'), $this->ip())) {
                    $validator->errors()->add('g-recaptcha-response', 'We could not confirm you are not a robot. Please tick the box again.');
                }
            },
        ];
    }

    public function e164(): ?string
    {
        return PhoneNumber::toE164((string) $this->input('phone'), (string) $this->input('country_code'));
    }
}

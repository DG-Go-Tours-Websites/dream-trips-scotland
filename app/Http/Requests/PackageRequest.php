<?php

namespace App\Http\Requests;

use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** The admin package form. */
class PackageRequest extends FormRequest
{
    /** Typed one per line, stored as lists. */
    public const LISTS = ['highlights', 'overnights', 'inclusions', 'exclusions', 'perks'];

    private const COMPLETE = 'form_complete';

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug($this->input('slug') ?: $this->input('title'))]);
    }

    public function rules(): array
    {
        $image = ['nullable', 'integer', 'exists:media,id'];
        $whole = ['nullable', 'integer', 'min:0', 'max:10000000'];

        return [
            // Sent as the last field: if it is missing, the server cut the form short.
            self::COMPLETE => ['accepted'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:150', Rule::unique('packages', 'slug')->ignore($this->route('package'))],
            'tour_type_id' => ['nullable', 'integer', 'exists:tour_types,id'],
            'destination_id' => ['nullable', 'integer', 'exists:destinations,id'],
            'days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'nights' => ['nullable', 'integer', 'min:0', 'max:365'],
            'price' => $whole,
            'regular_price' => $whole,
            'currency' => ['required', 'string', 'size:3'],
            'summary' => ['nullable', 'string', 'max:1000'],
            'description' => ['nullable', 'string', 'max:50000'],
            ...array_fill_keys(self::LISTS, ['nullable', 'string', 'max:20000']),
            'booked_count' => $whole,
            'review_count' => $whole,
            'review_noun' => ['required', 'string', 'max:40'],
            'urgency_style' => ['nullable', Rule::in(['price_rise', 'time_left'])],
            'urgency_label' => ['nullable', 'string', 'max:80'],
            'offer_ends_at' => ['nullable', 'date', Rule::requiredIf(fn () => filled($this->input('urgency_style')))],
            'card_media_id' => $image,
            'hero_media_id' => $image,
            'map_media_id' => $image,
            'social_media_id' => $image,
            'is_published' => ['boolean'],
            'is_featured' => ['boolean'],
            'sort_order' => $whole,
            'home_order' => $whole,
            'seo_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'noindex' => ['boolean'],

            'gallery' => ['nullable', 'array', 'max:60'],
            'gallery.*.media_id' => ['required', 'integer', 'exists:media,id'],
            'gallery.*.alt' => ['required', 'string', 'max:255'],
            'itinerary' => ['nullable', 'array', 'max:60'],
            'itinerary.*.title' => ['required', 'string', 'max:255'],
            'itinerary.*.body' => ['nullable', 'string', 'max:10000'],
            'itinerary.*.media_ids' => ['nullable', 'array', 'max:12'],
            'itinerary.*.media_ids.*' => ['integer', 'exists:media,id'],
            'faqs' => ['nullable', 'array', 'max:60'],
            'faqs.*.question' => ['required', 'string', 'max:255'],
            'faqs.*.answer' => ['required', 'string', 'max:5000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'gallery.*.alt' => 'photo description',
            'gallery.*.media_id' => 'photo',
            'itinerary.*.title' => 'day title',
            'faqs.*.question' => 'question',
            'faqs.*.answer' => 'answer',
            'offer_ends_at' => 'offer end date',
        ];
    }

    public function messages(): array
    {
        return ['slug.unique' => 'That address is already used, possibly by a package in the Trash.', 'form_complete.accepted' => 'The form was too large to be received in full, so nothing was saved.'];
    }

    /** Columns of the packages table, ready to save. */
    public function attributesToSave(): array
    {
        $data = collect($this->validated())->except([self::COMPLETE, 'gallery', 'itinerary', 'faqs'])->all();

        foreach (self::LISTS as $list) {
            $data[$list] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($data[$list] ?? ''))), 'strlen')) ?: null;
        }

        $data['description'] = HtmlSanitizer::clean($data['description'] ?? null);
        $data['currency'] = strtoupper($data['currency']);
        $data['sort_order'] ??= 0;
        $data['home_order'] ??= 0;

        return $data;
    }
}

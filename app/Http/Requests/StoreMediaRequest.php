<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:media,title'],
            'type' => ['required', 'string', Rule::in(['anime', 'movie', 'series', 'game', 'music', 'other'])],
            'synopsis' => ['required', 'string', 'max:5000'],
            'genres' => ['sometimes', 'array'],
            'genres.*' => ['string', 'max:60'],
            'episodes' => ['nullable', 'integer', 'min:0'],
            'score' => ['nullable', 'numeric', 'between:0,10'],
            'aura' => ['sometimes', 'string', Rule::in(['all', 'energy', 'melancholy', 'binge'])],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'external_url' => ['nullable', 'url', 'max:2048'],
        ];
    }
}

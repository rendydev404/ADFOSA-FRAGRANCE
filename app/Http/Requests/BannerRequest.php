<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check() && auth()->user()->is_admin;
    }

    public function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'required|url',
            'position' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'image' => 'image|mimes:jpeg,png,gif,webp|max:5120' // 5MB max
        ];

        if (!$this->banner) { // If creating new banner
            $rules['image'] = 'required|' . $rules['image'];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'start_date.after_or_equal' => 'Start date must be today or a future date',
            'end_date.after_or_equal' => 'End date must be after or equal to start date',
            'image.max' => 'Image size must not exceed 5MB'
        ];
    }
}

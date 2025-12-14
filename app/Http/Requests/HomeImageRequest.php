<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HomeImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:1024',
            'order'     => 'nullable|integer',
            'title_en'  => 'nullable|string|max:255',
            'title_ar'  => 'nullable|string|max:255',
            'text_en'   => 'nullable|string|max:255',
            'text_ar'   => 'nullable|string|max:255',
            'status'    => 'nullable|boolean',
            'link'    => 'required|url',

        ];
    }
}

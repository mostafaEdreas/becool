<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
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
            'title_en' => 'required|string|max:1000|unique:announcements,title_en,'. $this->route('announcement'),
            'title_ar' => 'required|string|max:1000|unique:announcements,title_ar,'. $this->route('announcement'),
            'status'   => 'required|boolean',
        ];
    }
}

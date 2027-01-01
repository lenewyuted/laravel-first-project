<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'label' => ['required', 'string'],
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'date' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => "Label harus dipilih",
            'title.required' => "Judul harus diisi",
            'title.max' => "Judul tidak boleh lebih dari 100 karakter",
            'description.required' => "Deskripsi harus diisi",
            'date.required' => "Tanggal harus diisi",
        ];
    }
}

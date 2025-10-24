<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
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
            'nama'          => ['required', 'string', 'max:150'],
            'deskripsi'     => ['nullable', 'string', 'max:10000'],
            'logo'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'website'       => ['nullable', 'url', 'max:255'],
            'alamat'        => ['nullable', 'string', 'max:255'],

            // helper opsional di form edit:
            'hapus_logo'        => ['nullable', 'boolean'],
            'regenerate_slug'   => ['nullable', 'boolean'], // kalau suatu saat mau regenerate slug
        ];
    }
}

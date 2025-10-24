<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJobCategoryRequest extends FormRequest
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
        $id = $this->route('kategori')?->id ?? $this->route('job_category')?->id ?? $this->job_category?->id ?? $this->id;

        return [
            'nama' => ['required', 'string', 'max:150', "unique:job_categories,nama,{$id}"],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobRequest extends FormRequest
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
            'company_id'      => ['required', 'exists:companies,id'],
            'title'           => ['required', 'string', 'max:200'],
            'deskripsi'       => ['nullable', 'string'],
            'min_gaji'        => ['nullable', 'integer', 'min:0'],
            'max_gaji'        => ['nullable', 'integer', 'min:0'],
            'job_category_id' => ['nullable', 'exists:job_categories,id'],
            'periode_gaji'    => ['required', 'in:per_bulan,per_minggu,per_hari'],
            'tampilkan_gaji'  => ['required', 'boolean'],
            'tipe'            => ['required', 'in:full_time,part_time,contract,internship,freelance'],
            'status'          => ['required', 'in:draft,published,closed'],
            'expired_at'      => ['nullable', 'date'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $min = $this->input('min_gaji');
            $max = $this->input('max_gaji');
            if ($min !== null && $max !== null && (int)$min > (int)$max) {
                $v->errors()->add('max_gaji', 'Maksimal gaji harus ≥ minimal gaji.');
            }
        });
    }
}

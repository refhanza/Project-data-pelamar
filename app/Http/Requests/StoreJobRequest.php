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
        return auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'department' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'type' => 'required|in:full-time,part-time,contract,internship',
            'min_experience' => 'required|integer|min:0|max:50',
            'description' => 'required|string|min:50',
            'requirements' => 'required|string|min:20',
            'status' => 'required|in:active,inactive,closed'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul posisi',
            'department' => 'departemen',
            'location' => 'lokasi',
            'type' => 'tipe pekerjaan',
            'min_experience' => 'pengalaman minimum',
            'description' => 'deskripsi',
            'requirements' => 'persyaratan',
            'status' => 'status'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul posisi wajib diisi.',
            'description.min' => 'Deskripsi minimal 50 karakter.',
            'requirements.min' => 'Persyaratan minimal 20 karakter.',
            'min_experience.integer' => 'Pengalaman minimum harus berupa angka.',
            'min_experience.min' => 'Pengalaman minimum tidak boleh kurang dari 0.',
            'min_experience.max' => 'Pengalaman minimum tidak boleh lebih dari 50 tahun.'
        ];
    }
}
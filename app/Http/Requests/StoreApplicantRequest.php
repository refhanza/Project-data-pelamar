<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isApplicant();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Basic Info
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'date_of_birth' => 'required|date|before:today|after:1950-01-01',
            
            // Biodata
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string|max:100',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'religion' => 'nullable|string|max:50',
            
            // Professional Info
            'education' => 'required|string|max:1000',
            'skills' => 'required|string|max:1000',
            'summary' => 'required|string|min:50|max:2000',
            
            // Social Links
            'linkedin_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
            
            // Emergency Contact
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'emergency_contact_relation' => 'nullable|string|max:50',
            
            // Files
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'phone' => 'nomor telepon',
            'address' => 'alamat',
            'date_of_birth' => 'tanggal lahir',
            'gender' => 'jenis kelamin',
            'nationality' => 'kewarganegaraan',
            'marital_status' => 'status pernikahan',
            'religion' => 'agama',
            'education' => 'pendidikan',
            'skills' => 'keahlian',
            'summary' => 'ringkasan profil',
            'linkedin_url' => 'URL LinkedIn',
            'portfolio_url' => 'URL Portfolio',
            'emergency_contact_name' => 'nama kontak darurat',
            'emergency_contact_phone' => 'telepon kontak darurat',
            'emergency_contact_relation' => 'hubungan kontak darurat',
            'photo' => 'foto profil',
            'cv' => 'CV/Resume'
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            // Basic Info
            'phone.required' => 'Nomor telepon wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'date_of_birth.required' => 'Tanggal lahir wajib diisi.',
            'date_of_birth.before' => 'Tanggal lahir harus sebelum hari ini.',
            'date_of_birth.after' => 'Tanggal lahir tidak valid.',
            
            // Biodata
            'gender.required' => 'Jenis kelamin wajib dipilih.',
            'gender.in' => 'Jenis kelamin tidak valid.',
            'nationality.required' => 'Kewarganegaraan wajib diisi.',
            'marital_status.in' => 'Status pernikahan tidak valid.',
            
            // Professional Info
            'education.required' => 'Pendidikan wajib diisi.',
            'skills.required' => 'Keahlian wajib diisi.',
            'summary.required' => 'Ringkasan profil wajib diisi.',
            'summary.min' => 'Ringkasan profil minimal 50 karakter.',
            'summary.max' => 'Ringkasan profil maksimal 2000 karakter.',
            
            // Social Links
            'linkedin_url.url' => 'URL LinkedIn tidak valid.',
            'portfolio_url.url' => 'URL Portfolio tidak valid.',
            
            // Emergency Contact
            'emergency_contact_phone.required_with' => 'Telepon kontak darurat wajib diisi jika nama diisi.',
            
            // Files
            'photo.image' => 'File foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat JPEG, PNG, atau JPG.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
            'cv.mimes' => 'CV harus berformat PDF, DOC, atau DOCX.',
            'cv.max' => 'Ukuran CV maksimal 5MB.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->sometimes(['emergency_contact_phone', 'emergency_contact_relation'], 'required', function ($input) {
            return !empty($input->emergency_contact_name);
        });
    }
}
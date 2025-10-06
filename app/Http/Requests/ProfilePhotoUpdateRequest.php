<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfilePhotoUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Izinkan semua user yang sudah login
    }

    public function rules(): array
    {
        return [
            // Validasi hanya untuk foto profil
            'foto_profil' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }
}
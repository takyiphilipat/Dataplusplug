<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
        'name'       => ['required', 'string', 'max:255',
                         'unique:users,name,' . $this->user()->id],
        'first_name' => ['required', 'string', 'max:255'],
        'last_name'  => ['required', 'string', 'max:255'],
        'mobile'     => ['nullable', 'string', 'max:15',
                         'unique:users,mobile,' . $this->user()->id],
        'avatar'     => ['nullable', 'image', 'max:2048'],
    ];
    }
}

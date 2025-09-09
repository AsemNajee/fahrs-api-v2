<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guest();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=> ReadyValidation::NAME,
            'slug'=> [...ReadyValidation::USER_SLUG, 'unique:users,slug'],
            'password' => ReadyValidation::PASSWORD, 
            'photo' => ReadyValidation::PHOTO
        ];
    }
}

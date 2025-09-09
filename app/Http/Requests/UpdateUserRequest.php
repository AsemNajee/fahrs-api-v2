<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // the currect is the user is can update only his information
        return (bool) Auth::user();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ReadyValidation::NAME,
            'slug' => [...ReadyValidation::USER_SLUG, Rule::unique('users', 'slug')->ignore(Auth::user()->slug)],
            // can not update the password
            // 'password' => ReadyValidation::PASSWORD,
            'photo' => ReadyValidation::PHOTO
        ];
    }
}

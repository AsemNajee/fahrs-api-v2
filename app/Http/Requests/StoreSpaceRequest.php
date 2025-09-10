<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Foundation\Http\FormRequest;

class StoreSpaceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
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
            'title'=> ReadyValidation::SPACE_TITLE,
            'slug'=> [...ReadyValidation::SPACE_SLUG, 'unique:spaces,slug'],
            // 'photo'=> ReadyValidation::PHOTO,
            // 'creatorId'=> ['exists:users,id'] // auto from the user's id
        ];
    }
}

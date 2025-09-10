<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSpaceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // the owner of the space can update it
        return false;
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
            // unique ignore the old slug
            'slug'=> ReadyValidation::SPACE_SLUG,
            'photo'=> ReadyValidation::PHOTO,
            // 'creatorId'=> ['exists:users,id'] // auto from the user's id
        ];
    }
}

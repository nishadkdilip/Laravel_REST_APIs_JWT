<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           "user_type" => ["required" , "string" , "in:admin,user" ],
           "name" => ["required", "string", "max:255"],
           "mobile" => ["required"],
           "email" => ["required", "unique:users,email" , "email"],
           "password" => ["required"]
        ];
    }
}

<?php

namespace App\Http\Requests\Auth;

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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    /**
     * Custom German error messages in PlauderStübchen tone.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Bitte wähle einen Rufnamen für das Stübchen.',
            'name.min' => 'Dein Rufname sollte mindestens 2 Zeichen lang sein.',
            'name.max' => 'Dein Rufname darf höchstens 50 Zeichen lang sein.',
            'email.required' => 'Bitte gib deine E-Mail-Adresse ein.',
            'email.email' => 'Bitte prüfe, ob die E-Mail-Adresse vollständig ist (mit @).',
            'email.unique' => 'Mit dieser E-Mail-Adresse gibt es schon einen Platz im Stübchen.',
            'password.required' => 'Bitte wähle ein persönliches Geheimwort.',
            'password.min' => 'Dein Geheimwort sollte mindestens 8 Zeichen lang sein.',
        ];
    }
}

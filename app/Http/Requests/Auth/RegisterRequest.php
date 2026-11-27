<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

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
     * @return array<string, array<int, string|Closure>>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:50',
                'regex:/^[a-zA-ZäöüÄÖÜß0-9]+$/u',
                'unique:users,name',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $normalized = Str::lower(trim((string) $value));
                    $exists = User::query()
                        ->whereRaw('LOWER(name) = ?', [$normalized])
                        ->exists();

                    if ($exists) {
                        $fail('Dieser Rufname ist im Stübchen leider schon vergeben. Wähle bitte einen anderen oder nutze einen Vorschlag.');
                    }
                },
            ],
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
            'name.regex' => 'Dein Rufname darf nur Buchstaben (auch Ä, Ö, Ü, ß) und Zahlen enthalten – ohne Leer- oder Sonderzeichen.',
            'name.unique' => 'Dieser Rufname ist im Stübchen leider schon vergeben. Wähle bitte einen anderen oder nutze einen Vorschlag.',
            'password.required' => 'Bitte wähle ein persönliches Passwort.',
            'password.min' => 'Dein Passwort sollte mindestens 8 Zeichen lang sein.',
        ];
    }
}

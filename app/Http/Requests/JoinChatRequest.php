<?php

namespace App\Http\Requests;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JoinChatRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['bail', 'required', 'string', 'min:2', 'max:20', 'regex:/^[\pL\pN _.-]+$/u', $this->nickIsFree(...)],
            'gender' => ['required', Rule::in(User::GENDERS)],
            'country' => ['required', 'string', 'regex:/^[A-Z]{2}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Zadaj nick.',
            'name.min' => 'Nick musí mať aspoň 2 znaky.',
            'name.max' => 'Nick môže mať najviac 20 znakov.',
            'name.regex' => 'Použi len písmená, čísla, medzeru, bodku, pomlčku alebo podčiarkovník.',
            'gender.*' => 'Vyber pohlavie.',
            'country.*' => 'Vyber krajinu.',
        ];
    }

    /**
     * A nick is taken only while somebody who uses it is still around.
     */
    private function nickIsFree(string $attribute, string $value, Closure $fail): void
    {
        $taken = User::query()
            ->whereRaw('lower(name) = ?', [mb_strtolower($value)])
            ->where('last_seen_at', '>', now()->subMinutes((int) config('session.lifetime')))
            ->exists();

        if ($taken) {
            $fail('Tento nick práve niekto používa.');
        }
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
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
        $isPatch = $this->isMethod('PATCH');

        // Saat update, abaikan judul milik media itu sendiri
        $unique = Rule::unique('media', 'title')->ignore($this->route('media'));
        return [

            'title' => $isPatch
                ? ['sometimes', 'string', 'max:255', $unique]
                : ['required', 'string', 'max:255', $unique],
            'type'  => $isPatch ? 'sometimes|string|max:50' : 'required|string|max:50',
            'genre' => $isPatch ? 'sometimes|string|max:100' : 'required|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique'   => 'Judul media sudah ada',
            'type.required'  => 'Jenis media wajib diisi',
            'genre.required' => 'Genre wajib diisi',
        ];
    }
}

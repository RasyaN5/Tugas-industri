<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
// use Illuminate\Contracts\Validation\Validator;
// use Illuminate\Http\Request;
use Illuminate\Foundation\Http\FormRequest;
// use Override;

class SiswaRequest extends FormRequest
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
            'nomor_induk'=>'required|string|max:20',
            'nama_lengkap'=>'required|string|max:255',
            'jenis_kelamin'=>'required|in:L,P',
            'tempat_lahir'=>'required|string',
            'tanggal_lahir'=>'required|date',
            'alamat'=>'required|string',
            'nomor_telepon'=>'nullable|string',
            'email'=>'required|email',
            'password'=>'required|string',
        ];
    }

    // #[Override]
    // public function failedValidation(Validator $validator)
    // {
    //     if(!$validator){
    //         abort('error');
    //     };
    //     // return parent::failedValidation($validator);
    // }
}

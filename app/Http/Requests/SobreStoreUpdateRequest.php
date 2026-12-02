<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SobreStoreUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'nome' => 'required',
            'telefone' => 'required',
            'email' => 'required|email',
            'endereco' => 'required',
            'nif' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'nome.required' => 'Informe o nome da Empresa!',
            'email.required' => 'Informe o email!',
            'email.email' => 'Informe o email correcto!',
            'telefone.required' => 'Informe o número de telefone!',
            'endereco.required' => 'Informe o endereço da empresa!',
            'nif.required' => 'Informe o NIF da empresa!'
        ];
    }
}

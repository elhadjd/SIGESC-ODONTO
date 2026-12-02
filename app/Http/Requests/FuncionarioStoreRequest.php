<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FuncionarioStoreRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
     
            return [
                
            'nome' => 'required|string|max:255',
            'data_nascimento' => 'required|date',
            'morada' => 'required|string',
            'bi' => 'required|string|max:50|unique:funcionarios,bi',
            'funcao' => 'required|in:Admin,Medico,Recepcao',
            'n_ordem' => 'required|string|max:50',
            'permition' => 'required|in:Admin,Medico,Recepcao',
        
        ];
    }
      public function messages()
    {
        return [
            'nome.required' => 'Informe o nome do funcionário!',
            'data_nascimento.required' => 'Informe a data de nascimento do funcionário!',
            'morada.required' => 'Informe a morada do funcionário!',
            'bi.required' => 'Informe o número de BI do funcionário!',
            'funcao.required' => 'Informe a função do funcionário!',
            'data_nascimento.date' => 'Informe a data de nascimento no formato correcto!',
            'permition.required' => 'Informe o tipo de permissão!'

        ];
    }
}
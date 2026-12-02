<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PacienteStoreUpdateRequest extends FormRequest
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
            'sexo' => 'required',
             'nif'  => 'required|unique:pacientes,nif',
            'nascimento' => 'required|date'
        ];
    }

    public function messages()
    {
        return [
            'nome.required' => 'Informe o nome do paciente!',
            'sexo.required' => 'Informe o sexo do paciente!',
              'nif.unique' => 'Já existe um paciente com este NIF.',
            'nascimento.required' => 'Informe a data de nascimento do paciente!',
            'nascimento.date' => 'Informe a data de nascimento no formato correcto!',
        ];
    }

}
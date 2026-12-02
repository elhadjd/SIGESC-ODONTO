<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConsultaStoreUpdateRequest extends FormRequest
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
            'id_marcacao' => 'required|integer',
            "consulta_status" => 'required|boolean',
            "fumante_status" => 'required|boolean',
            "alcoolico_status" => 'required|boolean',
            "diabetico_status" => 'required|boolean',
            "hipertenso_status" => 'required|boolean',
            "gravida_status" => 'required|boolean',
            "alergico_status" => 'required|boolean',
            "doenca_status" => 'required|boolean',
            "planejamento_final" => "required"
        ];
    }

    public function messages()
    {
        return [
            'id_marcacao.required' => 'Seleciona uma marcação para atender!',
            'id_marcacao.integer' => 'Aconteu um erro, que está impedir de salvar dos dados!',
            'planejamento_final.required' => 'Informe os procedimentos!'
        ];
    }
}
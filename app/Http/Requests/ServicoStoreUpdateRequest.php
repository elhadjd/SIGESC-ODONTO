<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Servico;

class ServicoStoreUpdateRequest extends FormRequest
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
            'nome'   => 'required',
            'preco'  => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'nome.required'   => 'Informe o nome do serviço!',
            'preco.required'  => 'Informe o preço do serviço!',
            'preco.numeric'   => 'O preço deve ser um valor numérico!',
        ];
    }
   
}
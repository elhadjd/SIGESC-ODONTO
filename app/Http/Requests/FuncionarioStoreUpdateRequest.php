<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FuncionarioStoreUpdateRequest extends FormRequest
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
            'nome' => 'sometimes|required|string|max:255',
            'data_nascimento' => 'sometimes|required|date',
            'morada' => 'sometimes|nullable|string',
            'bi' => 'sometimes|required|string|max:50',
            'funcao' => 'sometimes|required|in:Admin,Medico,Recepcao',
            'n_ordem' => 'sometimes|nullable|string|max:50',
            'permition' => 'sometimes|required|in:Admin,Medico,Recepcao',
        ];
    }
}
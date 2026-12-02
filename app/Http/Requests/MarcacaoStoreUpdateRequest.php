<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class MarcacaoStoreUpdateRequest extends FormRequest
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

        'id_paciente' => 'required|exists:pacientes,id',
        'id_funcionario' => 'required|exists:funcionarios,id',

        'data' => [
            'required',
            'date',
            'after_or_equal:today', // ⛔ bloqueia datas passadas

            Rule::unique('marcacao')
                ->ignore($this->marcacao) // importante no update
                ->where(function ($query) {
                    return $query
                        ->where('id_funcionario', $this->id_funcionario)
                        ->where('hora', $this->hora)
                        ->where('data', $this->data);
                })
        ],
     'hora' => [
            'required',
            function ($attribute, $value, $fail) {

                // se a data for hoje → validar hora
                if ($this->data == Carbon::today()->format('Y-m-d')) {

                    $horaAtual = Carbon::now()->format('H:i');

                    if ($value < $horaAtual) {
                        $fail('Não é possível marcar consulta em um horário que já passou.');
                    }
                }
            }
        ],
    ];
}

   public function messages()
{
    return [

        'data.required' => 'Informe a data da marcação!',
        'data.after_or_equal' => 'Não pode marcar consulta em data passada!',

        'hora.required' => 'Informe a hora da marcação!',

        'data.unique' => 'Este médico já possui uma consulta marcada neste horário.',
    ];
}
}
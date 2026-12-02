<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Marcacao extends Model
{
    //
    protected $table="marcacao";
    protected $fillable=["id","id_paciente","id_funcionario","data","hora","status"];

    /*
    public function search($filter = null){

        $results=$this->where(function($query) use($filter){

            if ($filter) {
                $query->where('nome_paciente','LIKE',"%{$filter}%");
                $query->where('status','=', 0);
            }

        })->paginate();

       return $results;

    }

    */

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'id_paciente');
    }

    public function medico()
    {
        return $this->belongsTo(Funcionario::class, 'id_funcionario');
    }
}
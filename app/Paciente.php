<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    //
    protected $table="pacientes";
    protected $fillable=["id", "nome", "sexo", "nascimento", "morada", "telefone", "nif"];

    public function search($filter = null){

        $results=$this->where(function($query) use($filter){

            if ($filter) {
                $query->where('nome','LIKE',"%{$filter}%");
            }

        })->paginate();

       return $results;

    }
}
<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Cargo;

class Funcionario extends Model
{
    //
    protected $table="funcionarios";
    protected $fillable=["nome","data_nascimento","morada","bi","funcao","n_ordem","permition"];

    public function search($filter = null){

        $results=$this->where(function($query) use($filter){

            if ($filter) {
                $query->where('nome','LIKE',"%{$filter}%");
            }

        })->paginate();

       return $results;

    }

    public function marcacoes()
    {
        return $this->hasMany(Marcacao::class, 'id_funcionario');
    }
}
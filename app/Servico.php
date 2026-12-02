<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Servico extends Model
{
    //
    protected $table="servicos";
    protected $fillable=["id","nome","preco"];


    public function search($filter = null){

        $results=$this->where(function($query) use($filter){

            if ($filter) {
                $query->where('nome','LIKE',"%{$filter}%");
            }

        })->paginate();

       return $results;

    }

}
<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Ficha extends Model
{
    //
    protected $table = "pacientes";

    public function search($filter = null){

        $results=$this->where(function($query) use($filter){

            if ($filter) {
                $query->where('nome','LIKE',"%{$filter}%");
            }

        })->paginate();

       return $results;

    }
}

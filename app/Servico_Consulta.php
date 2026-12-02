<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Servico_Consulta extends Model
{
    //
    protected $table="servico_consulta";
    protected $fillable=["id","id_consulta","id_servico","dente","valor","quantidade","total","created_at","updated_at"];

}
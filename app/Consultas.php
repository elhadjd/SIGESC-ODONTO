<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Consultas extends Model
{
    //

    protected $table = "consultas";
    protected $fillable=["id","id_marcacao","consulta_status","fumante_status","alcoolico_status","diabetico_status"
    ,"hipertenso_status","gravida_status","alergico_status","desc_alergia","doenca_status","desc_doenca","queija_principal"
    ,"exame_fisico","planejamento","medico"];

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

    
}
<?php

namespace App;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table="users";
    protected $fillable = [
        'id_funcionario', 'email', 'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
   public function search($filter = null){

        $results=$this->where(function($query) use($filter){

            if ($filter) {
                $query->where('name','LIKE',"%{$filter}%");
            }

        })->paginate();

       return $results;

    }
    public function funcionario()
{
    // Relaciona o id_funcionario do User com o id da tabela Funcionario
    return $this->belongsTo(\App\Funcionario::class, 'id_funcionario', 'id');
}

}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produto extends Model
{
    //Classe de Produtos
    protected $fillable = ["nome", "descricao", "preco", "quantidade"];
    
}

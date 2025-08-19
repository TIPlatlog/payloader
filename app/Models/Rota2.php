<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rota2 extends Model
{   
    protected $connection="mysql2";
    protected $table="rotas";
    use HasFactory;
    protected $guarded=[];
    protected $primaryKey = 'rota_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;
}

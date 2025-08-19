<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente2 extends Model
{ 

    protected $connection ="mysql2";
    use HasFactory;
    protected $guarded=[];
    protected $primaryKey = 'id_cliente';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;
}

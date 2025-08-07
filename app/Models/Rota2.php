<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rota extends Model
{   
    protected $connection="mysql2";
    use HasFactory;
    protected $guarded=[];
    protected $primaryKey = 'rota_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;
}

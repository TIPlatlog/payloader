<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rota extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $primaryKey = 'rota_id';
    public $incrementing = true;
    protected $keyType = 'int';
}

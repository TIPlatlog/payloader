<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payload extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
     public $timestamps = false;

	protected $casts=['data_de_insercao' => 'datetime'];
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Termo extends Model
{
    use HasFactory;


    protected $guarded = [];
    public $timestamps = false;
    protected $connection = 'mysql2';
    protected $table = 'termo';
}

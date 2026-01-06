<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class FormPayloads extends Model
{
    use HasFactory;
        use HasFactory;
  protected $table = 'form_payloads';
  protected $guarded=[];
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

}

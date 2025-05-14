<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $primaryKey = 'pedido_id';
    public $incrementing = true;
    protected $keyType = 'int';
public function items()
    {
        return $this->hasMany(Item::class, 'pedido_id'); 
    }

}

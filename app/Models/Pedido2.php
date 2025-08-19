<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido2 extends Model
{	

    use HasFactory;
    protected $table="pedidos";
    protected $guarded=[];
    protected $primaryKey = 'pedido_id';
    public $incrementing = true;
    protected $keyType = 'int'; 
    public $timestamps = false;
    protected $connection ="mysql2";


public function items()
    {
        return $this->hasMany(Item::class, 'pedido_id'); 
    }


}

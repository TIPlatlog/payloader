<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item2 extends Model
{
    use HasFactory;
    protected $connection="mysql2";
    protected $table='items';
    protected $guarded=[];
    protected $primaryKey = 'pedido_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    
    }
}

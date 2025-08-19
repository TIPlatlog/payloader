<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formulario2 extends Model
{
    use HasFactory;
    protected $connection="mysql2";
    protected $table = 'formulario';
    protected $guarded = [];
    protected $primaryKey = 'form_id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    public function pedForms()
    {
        return $this->hasMany(PedForm::class, 'form_id', 'form_id');
    }
}
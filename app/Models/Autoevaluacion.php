<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Autoevaluacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'fecha',
        'nivel_ansiedad',
        'nivel_depresion',
        'comentario',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class);
    }
}


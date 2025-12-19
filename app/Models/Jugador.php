<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Jugador extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'jugadores';

    // MongoDB usa _id
    protected $primaryKey = '_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'nombre',
        'nivel',
        'fecha_nacimiento',
        'atributos'
    ];

    protected $casts = [
        'atributos' => 'array',
        'fecha_nacimiento' => 'datetime',
        'nivel' => 'integer'
    ];
}
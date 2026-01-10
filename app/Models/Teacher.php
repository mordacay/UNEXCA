<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'cedula_tipo',
        'cedula_numero',
        'telefono_codigo',
        'telefono_numero',
    ];

    protected $appends = ['cedula_completa', 'telefono_completo'];

    public function getCedulaCompletaAttribute(): string
    {
        return "{$this->cedula_tipo}-{$this->cedula_numero}";
    }

    public function getTelefonoCompletoAttribute(): string
    {
        return "{$this->telefono_codigo}{$this->telefono_numero}";
    }
}


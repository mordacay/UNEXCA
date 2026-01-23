<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cedula_tipo',
        'cedula_numero',
        'telefono_codigo',
        'telefono_numero',
        'is_active',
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accesor para mostrar nombre completo
    public function getFullNameAttribute()
    {
        return $this->user->name . ' ' . $this->user->apellido;
    }

    // Accesor para mostrar estado
    public function getStatusLabelAttribute()
    {
        return $this->is_active ? 'Activo' : 'Inactivo';
    }
    protected static function booted()
    {
        static::deleting(function ($teacher) {
            if ($teacher->user) {
                $teacher->user->delete();
            }
        });
    }

}


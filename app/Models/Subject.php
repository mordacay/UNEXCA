<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Subject extends Model
{
    /** @use HasFactory<\Database\Factories\SubjectFactory> */
    use HasFactory;protected $fillable = [
        'nombre', 'codigo', 'descripcion',
        'carrera_id', 'teacher_id', 'trayecto_id', 'semestre_id'
    ];

    public function carrera() {
        return $this->belongsTo(Carrera::class);
    }

    public function teacher() {
        return $this->belongsTo(Teacher::class);
    }

    public function trayecto() {
        return $this->belongsTo(Trayecto::class);
    }

    public function semestre() {
        return $this->belongsTo(Semestre::class);
    }
}
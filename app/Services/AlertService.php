<?php

namespace App\Services;

class AlertService
{
    public static function success(
        string $title,
        ?string $text = null,
        array $options = []
    ): void {
        self::flash(array_merge([
            'icon' => 'success',
            'title' => $title,
            'text' => $text,
            'timer' => 2000,
            'showConfirmButton' => false,
        ], $options));
    }

    public static function error(
        string $title,
        ?string $text = null,
        array $options = []
    ): void {
        self::flash(array_merge([
            'icon' => 'error',
            'title' => $title,
            'text' => $text,
            'confirmButtonText' => 'Aceptar',
        ], $options));
    }

    public static function warning(
        string $title,
        ?string $text = null,
        array $options = []
    ): void {
        self::flash(array_merge([
            'icon' => 'warning',
            'title' => $title,
            'text' => $text,
        ], $options));
    }

    protected static function flash(array $data): void
    {
        session()->flash('swal', array_filter($data));
    }

    public static function toast(
    string $title,
    string $icon = 'success',
    array $options = []
): void {
    self::flash(array_merge([
        'toast' => true,
        'position' => 'top-end',
        'icon' => $icon,
        'title' => $title,
        'timer' => 3000,
        'showConfirmButton' => false,
    ], $options));
}

public static function confirm(string $title, ?string $text = null, array $options = []): array
    {
        return array_merge([
            'icon' => 'warning',
            'title' => $title,
            'text' => $text,
            'showCancelButton' => true,
            'confirmButtonText' => 'Sí',
            'cancelButtonText' => 'Cancelar',
        ], $options);
    }


}

<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert2 extends Component
{
    public string $klasea;

    public function __construct(string $type = 'info')
    {
        $this->klasea = match ($type) {
            'danger' => 'alerta-danger',
            'success' => 'alerta-success',
            default => 'alerta-info',
        };
    }

    public function render(): View
    {
        return view('components.alert2');
    }
}
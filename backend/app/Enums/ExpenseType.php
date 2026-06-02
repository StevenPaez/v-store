<?php

namespace App\Enums;

enum ExpenseType: string
{
    case Gasolina      = 'gasolina';
    case Llantas       = 'llantas';
    case Frenos        = 'frenos';
    case Aceite        = 'aceite';
    case Mantenimiento = 'mantenimiento';
    case Seguro        = 'seguro';
    case Impuestos     = 'impuestos';
    case Otro          = 'otro';
}

<?php

namespace App\Enums;

enum DispatchStatus: string
{
    case Pendiente = 'pendiente';
    case EnPreparacion = 'en_preparacion';
    case EnRuta = 'en_ruta';
    case Entregado = 'entregado';
    case Anulado = 'anulado';
}

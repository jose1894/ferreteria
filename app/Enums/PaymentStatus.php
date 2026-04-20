<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pendiente = 'pendiente';
    case Reportado = 'reportado';
    case Verificado = 'verificado';
    case Rechazado = 'rechazado';
    case Anulado = 'anulado';
}

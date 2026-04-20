<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Solicitud = 'solicitud';
    case Reservado = 'reservado';
    case Aprobado = 'aprobado';
    case EnPreparacion = 'en_preparacion';
    case Despachado = 'despachado';
    case Finalizado = 'finalizado';
    case Anulado = 'anulado';
    case Rechazado = 'rechazado';
}

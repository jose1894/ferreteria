<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function report(Order $order, array $data, User $user): Payment
    {
        return DB::transaction(function () use ($order, $data, $user) {
            $payment = Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'method' => $data['method'],
                    'status' => PaymentStatus::Reportado,
                    'amount' => $data['amount'],
                    'reported_at' => now(),
                    'reference' => $data['reference'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'meta' => $data['meta'] ?? null,
                ]
            );

            return $payment;
        });
    }

    public function verify(Payment $payment, User $user): Payment
    {
        return DB::transaction(function () use ($payment, $user) {
            $payment->refresh();

            if ($payment->status === PaymentStatus::Verificado) {
                throw new \RuntimeException('Payment already verified.');
            }

            $payment->update([
                'status' => PaymentStatus::Verificado,
                'verified_at' => now(),
            ]);

            return $payment;
        });
    }

    public function cancel(Payment $payment, User $user): Payment
    {
        return DB::transaction(function () use ($payment, $user) {
            $payment->update([
                'status' => PaymentStatus::Anulado,
                'cancelled_at' => now(),
                'cancelled_by' => $user->id,
            ]);

            return $payment;
        });
    }
}

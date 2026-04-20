<?php

namespace App\Actions\Payments;

use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentService;

class CancelPaymentAction
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function execute(Payment $payment, User $actor): Payment
    {
        return $this->paymentService->cancel($payment, $actor);
    }
}

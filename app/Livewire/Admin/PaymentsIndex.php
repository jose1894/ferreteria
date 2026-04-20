<?php

namespace App\Livewire\Admin;

use App\Actions\Payments\CancelPaymentAction;
use App\Actions\Payments\VerifyPaymentAction;
use App\Models\Payment;
use Livewire\Component;

class PaymentsIndex extends Component
{
    public function verify(int $paymentId, VerifyPaymentAction $action): void
    {
        $action->execute(Payment::findOrFail($paymentId), auth()->user());
        session()->flash('status', 'Payment verified');
    }

    public function cancel(int $paymentId, CancelPaymentAction $action): void
    {
        $action->execute(Payment::findOrFail($paymentId), auth()->user());
        session()->flash('status', 'Payment cancelled');
    }

    public function render()
    {
        $payments = Payment::query()->latest()->with('order')->get();

        return view('livewire.admin.payments-index', compact('payments'))
            ->layout('components.layouts.admin');
    }
}

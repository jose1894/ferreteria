<?php

namespace App\Actions\Dispatches;

use App\Models\Dispatch;
use App\Models\Order;
use App\Models\User;
use App\Services\DispatchService;

class UpdateDispatchAction
{
    public function __construct(private readonly DispatchService $dispatchService)
    {
    }

    public function execute(Order $order, array $data, User $actor): Dispatch
    {
        return $this->dispatchService->update($order, $data, $actor);
    }
}

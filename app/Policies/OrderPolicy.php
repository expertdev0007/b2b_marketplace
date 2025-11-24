<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function view(User $user, Order $order)
    {
        return $user->isAdmin() || 
               $order->buyer_id === $user->id || 
               $order->seller_id === $user->id;
    }

    public function update(User $user, Order $order)
    {
        return $user->isAdmin() || $order->seller_id === $user->id;
    }

    public function cancel(User $user, Order $order)
    {
        return $order->buyer_id === $user->id && $order->canBeCancelled();
    }
}




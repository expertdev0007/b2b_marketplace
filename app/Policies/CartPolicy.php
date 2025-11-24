<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Cart;

class CartPolicy
{
    public function update(User $user, Cart $cart)
    {
        return $cart->user_id === $user->id;
    }

    public function delete(User $user, Cart $cart)
    {
        return $cart->user_id === $user->id;
    }
}




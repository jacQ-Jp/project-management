<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Card;

class CardPolicy
{
    // === 1️⃣ Developer / Designer tidak bisa assign ke orang lain ===
    public function assign(User $user)
    {
        return in_array($user->role, ['lead', 'admin']);
    }

    // === 2️⃣ Developer / Designer hanya 1 tugas in_progress ===
    public function start(User $user, Card $card)
    {
        if (in_array($user->role, ['developer', 'designer'])) {
            $active = $user->cardAssignments()
                ->where('status', 'in_progress')
                ->count();

            return $active === 0;
        }

        return true; // Lead / Admin bebas
    }

    // === 3️⃣ Team Lead tidak bisa edit tugas yang sudah selesai ===
    public function edit(User $user, Card $card)
    {
        if ($user->role === 'lead' && $card->status === 'Done') {
            return false;
        }

        return in_array($user->role, ['lead', 'admin']);
    }

    // === 4️⃣ Approval hanya bisa oleh Team Lead atau Admin ===
    public function accept(User $user)
    {
        return in_array($user->role, ['lead', 'admin']);
    }

    // === 5️⃣ Hapus card hanya oleh admin ===
    public function delete(User $user)
    {
        return $user->role === 'admin';
    }
}

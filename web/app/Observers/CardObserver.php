<?php

namespace App\Observers;

use App\Models\Card;

class CardObserver
{
    /**
     * Handle the Card "created" event.
     */
    public function created(Card $card): void
    {
        $this->updateProjectStatus($card);
    }

    /**
     * Handle the Card "updated" event.
     */
    public function updated(Card $card): void
    {
        $this->updateProjectStatus($card);
    }

    /**
     * Handle the Card "deleted" event.
     */
    public function deleted(Card $card): void
    {
        $this->updateProjectStatus($card);
    }

    /**
     * Update project status when card changes
     */
    protected function updateProjectStatus(Card $card): void
    {
        if ($card->board && $card->board->project) {
            $card->board->project->updateStatusBasedOnProgress();
        }
    }
}

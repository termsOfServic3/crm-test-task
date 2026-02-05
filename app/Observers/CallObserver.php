<?php

namespace App\Observers;

use App\Models\Call;

class CallObserver
{
    /**
     * Handle the Call "created" event.
     */
    public function created(Call $call): void
    {
        $lead = $call->lead;

        if($lead->calls()->count() === 1 && $lead->status === 'new') {
            $lead->update(['status' => 'in_progress']);
        }

        if(!$lead->manager_id) {
            $lead->update(['manager_id' => $call->manager_id]);
        }

        if($call->result === 'success') {
            $lead->update(['status' => 'won']);
            return;
        }

        $this->checkConsecutiveNoAnswers($lead);
    }

    private function checkConsecutiveNoAnswers($lead): void
    {
        $lastThreeCalls = $lead->calls()
            ->latest('id')
            ->take(3)
            ->pluck('result')
            ->all();

        if (
            count($lastThreeCalls) === 3 &&
            collect($lastThreeCalls)->every(fn($result) => $result === 'no_answer')
        ) {
            $lead->update(['status' => 'lost']);
        }
    }

    /**
     * Handle the Call "updated" event.
     */
    public function updated(Call $call): void
    {
        //
    }

    /**
     * Handle the Call "deleted" event.
     */
    public function deleted(Call $call): void
    {
        //
    }

    /**
     * Handle the Call "restored" event.
     */
    public function restored(Call $call): void
    {
        //
    }

    /**
     * Handle the Call "force deleted" event.
     */
    public function forceDeleted(Call $call): void
    {
        //
    }
}

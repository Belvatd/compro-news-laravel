<?php

namespace App\Observers;

use Illuminate\Support\Facades\DB;

class SessionObserver
{
    /**
     * Handle the session "creating" event.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $session
     * @return void
     */
    public function creating($session)
    {
        if (isset($session->id_user)) {
            $session->user_id = $session->id_user;
        }
    }

    /**
     * Handle the session "updating" event.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $session
     * @return void
     */
    public function updating($session)
    {
        if (isset($session->id_user)) {
            $session->user_id = $session->id_user;
        }
    }
}
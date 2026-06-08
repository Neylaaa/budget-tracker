<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class NotificationController
{
    public function index()
    {
        $notifications =
            DB::table(
                'notifications'
            )
            ->where(
                'user_id',
                auth()->id()
            )
            ->latest()
            ->get();

        return view(
            'notifikasi',
            compact(
                'notifications'
            )
        );
    }
    public function read($id)
{
    DB::table('notifications')
        ->where(
            'id',
            $id
        )
        ->where(
            'user_id',
            auth()->id()
        )
        ->update([

            'is_read' => true

        ]);

    return back();
}
}

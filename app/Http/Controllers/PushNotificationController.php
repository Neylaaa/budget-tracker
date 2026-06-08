<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PushNotificationController extends Controller
{
    public function subscribe(Request $request)
    {
        DB::table('push_subscriptions')
            ->updateOrInsert(

                [
                    'user_id' => auth()->id()
                ],

                [
                    'endpoint' =>
                        $request->endpoint,

                    'p256dh' =>
                        $request->keys['p256dh'],

                    'auth' =>
                        $request->keys['auth'],

                    'updated_at' =>
                        now(),

                    'created_at' =>
                        now()
                ]

            );

        return response()->json([
            'success' => true
        ]);
    }
    public function test()
    {
        $subscription =
            DB::table('push_subscriptions')
                ->where(
                    'user_id',
                    auth()->id()
                )
                ->first();

        $auth = [
            'VAPID' => [
                'subject' => env('VAPID_SUBJECT'),
                'publicKey' => env('VAPID_PUBLIC_KEY'),
                'privateKey' => env('VAPID_PRIVATE_KEY'),
            ],
        ];

        $webPush =
            new \Minishlink\WebPush\WebPush(
                $auth
            );

        $webPush->queueNotification(
            \Minishlink\WebPush\Subscription::create([
                'endpoint' => $subscription->endpoint,
                'keys' => [
                    'p256dh' => $subscription->p256dh,
                    'auth' => $subscription->auth,
                ],
            ]),
            json_encode([
                'title' => '💖 Budget Tracker',
                'body'  => 'Notifikasi berhasil dikirim!',
            ])
        );

        foreach (
            $webPush->flush()
            as $report
        ) {}

        return 'Notifikasi dikirim';
    }
    public static function kirimPush(
    $userId,
    $title,
    $body
)
{
    DB::table('notifications')
        ->insert([

            'user_id' =>
                $userId,

            'title' =>
                $title,

            'message' =>
                $body,

            'created_at' =>
                now(),

            'updated_at' =>
                now()

        ]);

    $subscription =
        DB::table('push_subscriptions')
            ->where(
                'user_id',
                $userId
            )
            ->first();

    if (!$subscription) {
        return;
    }

    $auth = [

        'VAPID' => [

            'subject' =>
                env('VAPID_SUBJECT'),

            'publicKey' =>
                env('VAPID_PUBLIC_KEY'),

            'privateKey' =>
                env('VAPID_PRIVATE_KEY'),

        ],

    ];

    $webPush =
        new \Minishlink\WebPush\WebPush(
            $auth
        );

    $webPush->queueNotification(

        \Minishlink\WebPush\Subscription::create([

            'endpoint' =>
                $subscription->endpoint,

            'keys' => [

                'p256dh' =>
                    $subscription->p256dh,

                'auth' =>
                    $subscription->auth,

            ],

        ]),

        json_encode([

            'title' =>
                $title,

            'body' =>
                $body

        ])

    );

    foreach (
        $webPush->flush()
        as $report
    ) {}
}
}

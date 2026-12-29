<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Notifier
{
    /**
     * Kirim notifikasi di dalam aplikasi dan email pengingat.
     * Di localhost email ditulis ke storage/logs/laravel.log (MAIL_MAILER=log).
     */
    public static function send(iterable|User $users, string $title, string $message, ?string $url = null): void
    {
        $users = $users instanceof User ? [$users] : $users;

        foreach ($users as $user) {
            AppNotification::create([
                'user_id' => $user->id,
                'title' => $title,
                'message' => $message,
                'url' => $url,
            ]);

            if (! $user->email) {
                continue;
            }

            try {
                Mail::raw($message.($url ? "\n\n".url($url) : ''), function ($m) use ($user, $title) {
                    $m->to($user->email, $user->name)->subject('[BrewCare] '.$title);
                });
            } catch (\Throwable $e) {
                Log::warning('Email notifikasi gagal dikirim: '.$e->getMessage());
            }
        }
    }

    public static function role(string ...$roles): \Illuminate\Support\Collection
    {
        return User::whereIn('role', $roles)->get();
    }
}

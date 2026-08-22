<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id', 'title', 'message', 'type', 'is_read'];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create one notification per user in $users. Used to fan a single event
     * out to every recipient (e.g. everyone with a given permission).
     */
    public static function notifyUsers($users, string $title, string $message, string $type): void
    {
        foreach ($users as $user) {
            static::create([
                'user_id' => $user->id,
                'title'   => $title,
                'message' => $message,
                'type'    => $type,
            ]);
        }
    }
}

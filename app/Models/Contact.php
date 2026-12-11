<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    public const DEFAULT_BOOKING_URL = 'https://booking.medflex.ru/?user=176b72f48c940d2370217d001935a7e4&isRoundWidget=true';

    protected $fillable = [
        'adress',
        'sms',
        'schedule',
        'vk_url',
        'max_url',
        'dgis_api_key',
        'booking_url',
    ];

    public function mails()
    {
        return $this->hasMany(Mail::class);
    }

    public function phones()
    {
        return $this->hasMany(Phone::class);
    }
}
<?php

return [

    /**
     * The SMS service to use.
     */
    'driver' => env('SMS_DRIVER', 'netgsm'),

    /**
     * Twilio driver settings
     */
    'twilio' => [
        'transport' => \Fowitech\Sms\Drivers\Twilio::class,
        'account_sid' => env('TWILIO_ACCOUNT_SID', ''),
        'auth_token' => env('TWILIO_AUTH_TOKEN', ''),
        'phone' => env('TWILIO_PHONE', ''),
        'options' => [
            'verify' => true,
        ]
    ],

    /**
     * Netgsm driver settings
     */
    'netgsm' => [
        'transport' => \Fowitech\Sms\Drivers\Netgsm::class,
        'sender' => env('NETGSM_SENDER', ''),
        'username' => env('NETGSM_USERNAME', ''),
        'password' => env('NETGSM_PASSWORD', ''),
        'options' => [
            //
        ]
    ],

    /**
     * Verimor driver settings
     */
    'verimor' => [
        'transport' => \Fowitech\Sms\Drivers\Verimor::class,
        'sender' => env('VERIMOR_SENDER', ''),
        'username' => env('VERIMOR_USERNAME', ''),
        'password' => env('VERIMOR_PASSWORD', ''),
        'options' => [
            'datacoding' => 0, // 0, 1 or 2
            'is_commercial' => false,
            'iys_recipient_type' => 'BIREYSEL', // TACIR
            'verify' => true,
        ]
    ],

    /**
     * Mutlucell driver settings
     */
    'mutlucell' => [
        'transport' => \Fowitech\Sms\Drivers\Mutlucell::class,
        'sender' => env('MUTLUCELL_SENDER', ''),
        'username' => env('MUTLUCELL_USERNAME', ''),
        'password' => env('MUTLUCELL_PASSWORD', ''),
        'options' => [
            'verify' => true,
        ]
    ],

    /**
     * Iletimerkezi driver settings
     */
    'iletimerkezi' => [
        'transport' => \Fowitech\Sms\Drivers\Iletimerkezi::class,
        'sender' => env('ILETIMERKEZI_SENDER', ''),
        'key' => env('ILETIMERKEZI_KEY', ''),
        'hash' => env('ILETIMERKEZI_HASH', ''),
        'options' => [
            'iys' => '1',
            'iysList' => 'BIREYSEL',
            'verify' => true,
        ]
    ],

    /**
     * Vatansms driver settings
     */
    'vatansms' => [
        'transport' => \Fowitech\Sms\Drivers\Vatansms::class,
        'sender' => env('VATANSMS_SENDER', ''),
        'userno' => env('VATANSMS_USERNO', ''),
        'username' => env('VATANSMS_USERNAME', ''),
        'password' => env('VATANSMS_PASSWORD', ''),
        'options' => [
            'tur' => 'Normal', // Normal, Turkce
            'verify' => true,
        ]
    ],

    /**
     * Toplusms driver settings
     */
    'toplusms' => [
        'transport' => \Fowitech\Sms\Drivers\Toplusms::class,
        'sender' => env('TOPLUSMS_SENDER', ''),
        'api_id' => env('TOPLUSMS_API_ID', ''),
        'api_key' => env('TOPLUSMS_API_KEY', ''),
        'options' => [
            'message_type' => 'normal', // normal, turkce
            'message_content_type' => 'bilgi', // bilgi, ticari
            // 'send_time' => '2026-02-18 12:00:00',
            'verify' => true,
        ]
    ]
];

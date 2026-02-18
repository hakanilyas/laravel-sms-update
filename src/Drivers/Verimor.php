<?php

namespace Fowitech\Sms\Drivers;

use Exception;

class Verimor extends Driver
{
    protected $options = [];
    protected $baseUrl = 'https://sms.verimor.com.tr/v2/';

    public function __construct($options = [])
    {
        $this->sender = config('sms.verimor.sender');
        $this->username = config('sms.verimor.username');
        $this->password = config('sms.verimor.password');
        $this->client = $this->getInstance();
        $this->options = $options;
    }

    public function send($options = [])
    {
        $options = array_merge($this->options, $options);

        $payload = [
            "username" => $this->username,
            "password" => $this->password,
            "source_addr" => $this->sender,
            "custom_id" => $options['custom_id'] ?? time(),
            "datacoding" => isset($options['datacoding']) ? (int) $options['datacoding'] : 0,
            "messages" => [
                [
                    "msg" => $this->text,
                    "dest" => $this->recipients
                ]
            ]
        ];

        if (array_key_exists('is_commercial', $options)) {
            $payload['is_commercial'] = (bool) $options['is_commercial'];
        }

        if (!empty($options['iys_recipient_type'])) {
            $payload['iys_recipient_type'] = $options['iys_recipient_type'];
        }

        if (!empty($options['send_at'])) {
            $payload['send_at'] = $options['send_at'];
        }

        try {
            $response = $this->client->request('POST', $this->baseUrl . 'send.json', [
                'timeout' => 60,
                'verify' => $options['verify'] ?? true,
                'headers' => [
                    'Content-Type' => 'application/json'
                ],
                'json' => $payload
            ]);

            if ($response->getStatusCode() == 200) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $exception) {
            return false;
        }
    }
}

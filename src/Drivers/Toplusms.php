<?php

namespace Fowitech\Sms\Drivers;

use Exception;

class Toplusms extends Driver
{
    private $baseUrl = 'https://api.toplusmspaketleri.com/api/v1/1toN';
    private $api_id;
    private $api_key;
    private $options = [];

    public function __construct($options = [])
    {
        $this->sender = config('sms.toplusms.sender');
        $this->api_key = config('sms.toplusms.api_key');
        $this->api_id = config('sms.toplusms.api_id');
        $this->client = $this->getInstance();
        $this->options = $options;
    }

    public function send($options = [])
    {
        $options = array_merge($this->options, $options);

        $params = [
            'api_id' => $this->api_id,
            'api_key' => $this->api_key,
            'sender' => $this->sender,
            'message_type' => $options['message_type'] ?? 'normal',
            'message' => $this->text,
            'phones' => $this->recipients
        ];

        if (!empty($options['message_content_type'])) {
            $params['message_content_type'] = $options['message_content_type'];
        }

        if (!empty($options['send_time'])) {
            $params['send_time'] = $options['send_time'];
        }

        try {
            $response = $this->client->request('POST', $this->baseUrl, [
                'timeout' => 100,
                'verify' => $options['verify'] ?? true,
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => $params
            ]);

            $content = json_decode($response->getBody()->getContents(), true);
            $status = $content['status'] ?? null;

            if ($status == 200 || (is_string($status) && strtolower($status) === 'success')) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $exception) {
            return false;
        }
    }
}

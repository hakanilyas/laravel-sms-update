<?php

namespace Fowitech\Sms\Drivers;

use Exception;

class Iletimerkezi extends Driver
{
    private $baseUrl = 'https://api.iletimerkezi.com/v1/';
    private $options = [];

    public function __construct($options = [])
    {
        $this->sender = config('sms.iletimerkezi.sender');
        $this->username = config('sms.iletimerkezi.key');
        $this->password = config('sms.iletimerkezi.hash');
        $this->client = $this->getInstance();
        $this->options = $options;
    }

    public function send($options = [])
    {
        $options = array_merge($this->options, $options);

        try {
            $response = $this->client->request('POST', $this->baseUrl . 'send-sms/json', [
                'timeout' => 100,
                'verify' => $options['verify'] ?? true,
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    "request" => [
                        "authentication" => [
                            "key" => $this->username,
                            "hash" => $this->password
                        ],
                        "order" => [
                            "sender" => $this->sender,
                            "sendDateTime" => [],
                            "iys" => isset($options['iys']) ? $options['iys'] : "1",
                            "iysList" => isset($options['iysList']) ? $options['iysList'] : "BIREYSEL",
                            "message" => [
                                "text" => $this->text,
                                "receipents" => [
                                    "number" => $this->recipients
                                ]
                            ]
                        ]
                    ],
                ]
            ]);

            $content = json_decode($response->getBody()->getContents(), true);
            if ($content['response']['status']['code'] == 200) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $exception) {
            return false;
        }
    }
}

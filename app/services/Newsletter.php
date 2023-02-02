<?php

namespace App\services;

use MailchimpMarketing\ApiClient;

class Newsletter
{
    public function subscribe(string $email, string $list = null){
        $list ??= config('app.mailchimp.lists.subscribers');
        return $this->client()->lists->addListMember($list, [
            "email_address" => $email,
            "status" => "subscribed",
        ]);
    }

    public function client(): ApiClient
    {
        return (new ApiClient())->setConfig([
            'apiKey' => config('app.mailchimp.key'),
            'server' => 'us21'
        ]);
    }
}

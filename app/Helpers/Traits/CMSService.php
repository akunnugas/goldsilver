<?php

namespace App\Helpers\Traits;

trait CMSService
{
    public static function clients(string $serviceName)
    {
        $service = self::getServices()[$serviceName];
        $clients = [];
        $clients['service'] = $service['name'];
        $clients['fields'] = $service['fields'];
        $clients['data'] = self::requestClients($service['product_id']);
        $clients['data'] = array_map(
            fn ($item) => array_combine($clients['fields'], array_map(fn ($value) => $item->{$value}, $clients['fields'])),
            $clients['data']
        );
        return $clients;
    }

    protected static function requestClients(string|null $idproduct = null)
    {
        $cmsUrl = config('app.cms_url');
        $cmsSecret = config('app.cms_secret');
        $cmsToken = config('app.cms_token');

        $endpoint = '/siakadcloud/isclientsimple';
        $client = new \GuzzleHttp\Client();

        $response = $client->request('GET', $cmsUrl . $endpoint, [
            'headers' => [
                'Secret-App' => $cmsSecret,
                'Token-Authorization' => $cmsToken,
                'content-type' => 'application/json',
            ],
            'body' => json_encode([
                "idproduk" => $idproduct
            ])
        ]);

        $response = json_decode($response->getBody()->getContents());
        return $response;
    }
}

<?php

namespace App\Services;

use Google\Ads\GoogleAds\Lib\V23\GoogleAdsClientBuilder; // Usando v23 (actual 2026)
use Google\Ads\GoogleAds\Lib\OAuth2TokenBuilder;

class GoogleAdsService
{
    public function getClient(string $hotelCustomerId, string $mccId)
    {
        $oAuth2Credential = (new OAuth2TokenBuilder())
            ->withClientId(config('services.google_ads.client_id'))
            ->withClientSecret(config('services.google_ads.client_secret'))
            ->withRefreshToken(config('services.google_ads.refresh_token'))
            ->build();

        return (new GoogleAdsClientBuilder())
            ->withDeveloperToken(config('services.google_ads.developer_token'))
            ->withOAuth2Credential($oAuth2Credential)
            ->withLoginCustomerId($mccId) // El MCC específico para este hotel
            ->build();
    }



}

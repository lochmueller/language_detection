<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Location;

use Lochmueller\LanguageDetection\Domain\Model\Dto\SiteConfiguration;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

/**
 * IP2Location.io answers without a key (1,000 lookups a day). An optional key
 * (free plan: 50,000 lookups a month) is sent as the "key" query parameter.
 */
#[AsTaggedItem(priority: 10)]
class Ip2LocationIoLocation extends AbstractLocation
{
    public const IDENTIFIER = 'ip2location-io';

    public function getIdentifier(): string
    {
        return self::IDENTIFIER;
    }

    public function getLabel(): string
    {
        return 'IP2Location.io';
    }

    public function getCountryCode(string $ip, SiteConfiguration $configuration): ?string
    {
        $query = ['ip' => $ip, 'format' => 'json'];
        if ($configuration->getIpLocationServiceApiKey() !== '') {
            $query['key'] = $configuration->getIpLocationServiceApiKey();
        }

        $result = $this->fetchJson('https://api.ip2location.io/?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986));
        $countryCode = $result->country_code ?? null;

        return \is_string($countryCode) && \strlen($countryCode) === 2 ? $countryCode : null;
    }
}

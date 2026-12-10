<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Location;

use Lochmueller\LanguageDetection\Domain\Model\Dto\SiteConfiguration;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

/**
 * ip-api.com (HTTP only in the free plan).
 */
#[AsTaggedItem(priority: 30)]
class IpApiLocation extends AbstractLocation
{
    public const IDENTIFIER = 'ip-api';

    public function getIdentifier(): string
    {
        return self::IDENTIFIER;
    }

    public function getLabel(): string
    {
        return 'ip-api.com';
    }

    public function getCountryCode(string $ip, SiteConfiguration $configuration): ?string
    {
        $result = $this->fetchJson('http://ip-api.com/json/' . $ip);
        if ($result === null || ($result->status ?? null) !== 'success') {
            return null;
        }

        $countryCode = $result->countryCode ?? null;

        return \is_string($countryCode) && $countryCode !== '' ? $countryCode : null;
    }
}

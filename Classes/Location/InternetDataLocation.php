<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Location;

use Lochmueller\LanguageDetection\Domain\Model\Dto\SiteConfiguration;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

/**
 * InternetData (api.internetdata.io).
 */
#[AsTaggedItem(priority: 20)]
class InternetDataLocation extends AbstractLocation
{
    public const IDENTIFIER = 'internetdata';

    public function getIdentifier(): string
    {
        return self::IDENTIFIER;
    }

    public function getLabel(): string
    {
        return 'InternetData';
    }

    public function getCountryCode(string $ip, SiteConfiguration $configuration): ?string
    {
        $result = $this->fetchJson('https://api.internetdata.io/' . $ip);
        $location = $result->location ?? null;
        $countryCode = $location instanceof \stdClass ? ($location->country ?? null) : null;

        return \is_string($countryCode) && $countryCode !== '' ? $countryCode : null;
    }
}

<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Location;

use Lochmueller\LanguageDetection\Domain\Model\Dto\SiteConfiguration;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

/**
 * An IP location service, that resolves the country of an IP address.
 * Every implementation is tagged automatically and offered in the site configuration
 * (option "ipLocationService"), so other extensions can add their own services.
 */
#[AutoconfigureTag(LocationInterface::TAG)]
interface LocationInterface
{
    public const TAG = 'language_detection.location';

    /**
     * Value of the site configuration option "ipLocationService".
     */
    public function getIdentifier(): string;

    /**
     * Label of the service in the site configuration.
     */
    public function getLabel(): string;

    /**
     * ISO 3166-1 alpha-2 country code of the IP address or NULL, if the lookup fails.
     */
    public function getCountryCode(string $ip, SiteConfiguration $configuration): ?string;
}

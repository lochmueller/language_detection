<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Service;

use Lochmueller\LanguageDetection\Domain\Model\Dto\SiteConfiguration;
use Lochmueller\LanguageDetection\Location\LocationInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use TYPO3\CMS\Core\Cache\Frontend\FrontendInterface;

/**
 * Resolve the country of an IP address with the IP location service of the site configuration.
 */
class IpLocation
{
    private const LIFETIME_SUCCESS = 86400; // 24h
    private const LIFETIME_FAILURE = 600;   // 10min

    /**
     * @param iterable<LocationInterface> $locations
     */
    public function __construct(
        #[AutowireIterator(LocationInterface::TAG)]
        private iterable $locations,
        #[Autowire(service: 'cache.language_detection_ip_location')]
        private FrontendInterface $ipLocationCache,
    ) {}

    public function getCountryCode(string $ip, SiteConfiguration $configuration): ?string
    {
        if ($ip === '') {
            return null;
        }

        $location = $this->getLocation($configuration->getIpLocationService());
        if ($location === null) {
            return null;
        }

        // IPs contain "." / ":" which are not allowed in cache identifiers
        $cacheIdentifier = sha1($location->getIdentifier() . '|' . $ip);

        $cached = $this->ipLocationCache->get($cacheIdentifier);
        if (is_array($cached)) {
            return $cached['countryCode']; // may be null (cached failure)
        }

        $countryCode = $location->getCountryCode($ip, $configuration);

        $this->ipLocationCache->set(
            $cacheIdentifier,
            ['countryCode' => $countryCode],
            [],
            $countryCode === null ? self::LIFETIME_FAILURE : self::LIFETIME_SUCCESS
        );

        return $countryCode;
    }

    public function getLocation(string $identifier): ?LocationInterface
    {
        foreach ($this->locations as $location) {
            if ($location->getIdentifier() === $identifier) {
                return $location;
            }
        }

        return null;
    }

    /**
     * @return iterable<LocationInterface>
     */
    public function getLocations(): iterable
    {
        return $this->locations;
    }
}

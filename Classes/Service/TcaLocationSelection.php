<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Service;

use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;

/**
 * Items of the site configuration option "ipLocationService", based on the registered IP location services.
 */
#[Autoconfigure(public: true)]
class TcaLocationSelection
{
    public function __construct(protected IpLocation $ipLocation) {}

    /**
     * @param mixed[] $configuration
     */
    public function get(array &$configuration): void
    {
        foreach ($this->ipLocation->getLocations() as $location) {
            $configuration['items'][] = [
                'label' => $location->getLabel(),
                'value' => $location->getIdentifier(),
            ];
        }
    }
}

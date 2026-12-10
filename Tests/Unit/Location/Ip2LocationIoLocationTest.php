<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Tests\Unit\Location;

use Lochmueller\LanguageDetection\Location\AbstractLocation;
use Lochmueller\LanguageDetection\Location\Ip2LocationIoLocation;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @internal
 */
#[CoversClass(Ip2LocationIoLocation::class)]
#[CoversClass(AbstractLocation::class)]
class Ip2LocationIoLocationTest extends AbstractLocationTestCase
{
    public function testMetaData(): void
    {
        $location = new Ip2LocationIoLocation($this->getRequestFactory());

        self::assertSame('ip2location-io', $location->getIdentifier());
        self::assertSame('IP2Location.io', $location->getLabel());
    }

    public function testGetLocationForValidIp(): void
    {
        $location = new Ip2LocationIoLocation($this->getRequestFactory());

        self::assertEquals('US', $location->getCountryCode('8.8.8.8', $this->getConfiguration(Ip2LocationIoLocation::IDENTIFIER)));
    }

    public function testGetLocationForInvalidIp(): void
    {
        $location = new Ip2LocationIoLocation($this->getRequestFactory());

        self::assertNull($location->getCountryCode('0.0.0.0', $this->getConfiguration(Ip2LocationIoLocation::IDENTIFIER)));
    }

    public function testGetLocationForInvalidApiKey(): void
    {
        $location = new Ip2LocationIoLocation($this->getRequestFactory());

        self::assertNull($location->getCountryCode('8.8.8.8', $this->getConfiguration(Ip2LocationIoLocation::IDENTIFIER, 'invalid-key')));
    }
}

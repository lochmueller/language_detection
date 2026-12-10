<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Tests\Unit\Location;

use Lochmueller\LanguageDetection\Location\AbstractLocation;
use Lochmueller\LanguageDetection\Location\IpApiLocation;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @internal
 */
#[CoversClass(IpApiLocation::class)]
#[CoversClass(AbstractLocation::class)]
class IpApiLocationTest extends AbstractLocationTestCase
{
    public function testMetaData(): void
    {
        $location = new IpApiLocation($this->getRequestFactory());

        self::assertSame('ip-api', $location->getIdentifier());
        self::assertSame('ip-api.com', $location->getLabel());
    }

    public function testGetLocationForValidIp(): void
    {
        $location = new IpApiLocation($this->getRequestFactory());

        self::assertEquals('US', $location->getCountryCode('8.8.8.8', $this->getConfiguration(IpApiLocation::IDENTIFIER)));
    }

    public function testGetLocationForInvalidIp(): void
    {
        $location = new IpApiLocation($this->getRequestFactory());

        self::assertNull($location->getCountryCode('0.0.0.0', $this->getConfiguration(IpApiLocation::IDENTIFIER)));
    }
}

<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Tests\Unit\Location;

use Lochmueller\LanguageDetection\Location\AbstractLocation;
use Lochmueller\LanguageDetection\Location\InternetDataLocation;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @internal
 */
#[CoversClass(InternetDataLocation::class)]
#[CoversClass(AbstractLocation::class)]
class InternetDataLocationTest extends AbstractLocationTestCase
{
    public function testMetaData(): void
    {
        $location = new InternetDataLocation($this->getRequestFactory());

        self::assertSame('internetdata', $location->getIdentifier());
        self::assertSame('InternetData', $location->getLabel());
    }

    public function testGetLocationForValidIp(): void
    {
        $location = new InternetDataLocation($this->getRequestFactory());

        self::assertEquals('US', $location->getCountryCode('8.8.8.8', $this->getConfiguration(InternetDataLocation::IDENTIFIER)));
    }

    public function testGetLocationForInvalidIp(): void
    {
        $location = new InternetDataLocation($this->getRequestFactory());

        self::assertNull($location->getCountryCode('0.0.0.0', $this->getConfiguration(InternetDataLocation::IDENTIFIER)));
    }
}

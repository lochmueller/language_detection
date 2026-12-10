<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Tests\Unit\Service;

use Lochmueller\LanguageDetection\Domain\Model\Dto\SiteConfiguration;
use Lochmueller\LanguageDetection\Location\LocationInterface;
use Lochmueller\LanguageDetection\Service\IpLocation;
use Lochmueller\LanguageDetection\Tests\Unit\AbstractUnitTest;
use PHPUnit\Framework\Attributes\CoversClass;
use TYPO3\CMS\Core\Cache\Backend\TransientMemoryBackend;
use TYPO3\CMS\Core\Cache\Frontend\VariableFrontend;
use TYPO3\CMS\Core\Information\Typo3Version;

/**
 * @internal
 */
#[CoversClass(IpLocation::class)]
class IpLocationTest extends AbstractUnitTest
{
    protected function setUp(): void
    {
        $this->resetSingletonInstances = true;
        parent::setUp();
    }

    public function testEmptyIpDirectNull(): void
    {
        $location = $this->createMock(LocationInterface::class);
        $location->expects(self::never())->method('getCountryCode');

        $ipLocation = new IpLocation([$location], $this->getNullCache('language_detection_ip_location'));

        self::assertNull($ipLocation->getCountryCode('', $this->getConfiguration('first')));
    }

    public function testUsesTheConfiguredLocation(): void
    {
        $ipLocation = new IpLocation(
            [$this->getLocation('first', 'DE'), $this->getLocation('second', 'US')],
            $this->getNullCache('language_detection_ip_location')
        );

        self::assertSame('US', $ipLocation->getCountryCode('8.8.8.8', $this->getConfiguration('second')));
        self::assertSame('DE', $ipLocation->getCountryCode('8.8.8.8', $this->getConfiguration('first')));
    }

    public function testUnknownLocationReturnsNull(): void
    {
        $ipLocation = new IpLocation([$this->getLocation('first', 'DE')], $this->getNullCache('language_detection_ip_location'));

        self::assertNull($ipLocation->getCountryCode('8.8.8.8', $this->getConfiguration('unknown')));
        self::assertNull($ipLocation->getLocation('unknown'));
    }

    public function testResultIsCachedPerLocation(): void
    {
        $first = $this->createMock(LocationInterface::class);
        $first->method('getIdentifier')->willReturn('first');
        $first->expects(self::once())->method('getCountryCode')->willReturn(null);

        $second = $this->createMock(LocationInterface::class);
        $second->method('getIdentifier')->willReturn('second');
        $second->expects(self::once())->method('getCountryCode')->willReturn('US');

        $cache = new VariableFrontend('language_detection_ip_location', $this->createTransientMemoryBackend());
        $ipLocation = new IpLocation([$first, $second], $cache);

        $results = [];
        foreach (['first', 'first', 'second', 'second'] as $service) {
            $results[] = $ipLocation->getCountryCode('8.8.8.8', $this->getConfiguration($service));
        }

        self::assertSame([null, null, 'US', 'US'], $results);
    }

    public function testGetLocations(): void
    {
        $locations = [$this->getLocation('first', 'DE')];
        $ipLocation = new IpLocation($locations, $this->getNullCache('language_detection_ip_location'));

        self::assertSame($locations, $ipLocation->getLocations());
        self::assertSame($locations[0], $ipLocation->getLocation('first'));
    }

    protected function getLocation(string $identifier, ?string $countryCode): LocationInterface
    {
        $location = self::createStub(LocationInterface::class);
        $location->method('getIdentifier')->willReturn($identifier);
        $location->method('getCountryCode')->willReturn($countryCode);

        return $location;
    }

    protected function createTransientMemoryBackend(): TransientMemoryBackend
    {
        // TYPO3 v13 requires a $context argument, v14 only accepts an options array
        if ((new Typo3Version())->getMajorVersion() >= 14) {
            return new TransientMemoryBackend();
        }

        return new TransientMemoryBackend('Testing');
    }

    protected function getConfiguration(string $service): SiteConfiguration
    {
        return new SiteConfiguration(true, false, '', false, 307, '', 0, '', 0, '', 'After', 4, $service);
    }
}

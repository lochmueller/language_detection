<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Tests\Unit\Service;

use Lochmueller\LanguageDetection\Location\InternetDataLocation;
use Lochmueller\LanguageDetection\Location\IpApiLocation;
use Lochmueller\LanguageDetection\Service\IpLocation;
use Lochmueller\LanguageDetection\Service\TcaLocationSelection;
use Lochmueller\LanguageDetection\Tests\Unit\AbstractUnitTest;
use PHPUnit\Framework\Attributes\CoversClass;

/**
 * @internal
 */
#[CoversClass(TcaLocationSelection::class)]
class TcaLocationSelectionTest extends AbstractUnitTest
{
    public function testItemsAreBasedOnTheRegisteredLocations(): void
    {
        $ipLocation = new IpLocation(
            [new IpApiLocation($this->getRequestFactory()), new InternetDataLocation($this->getRequestFactory())],
            $this->getNullCache('language_detection_ip_location')
        );
        $configuration = ['items' => []];

        (new TcaLocationSelection($ipLocation))->get($configuration);

        self::assertSame([
            'items' => [
                ['label' => 'ip-api.com', 'value' => 'ip-api'],
                ['label' => 'InternetData', 'value' => 'internetdata'],
            ],
        ], $configuration);
    }
}

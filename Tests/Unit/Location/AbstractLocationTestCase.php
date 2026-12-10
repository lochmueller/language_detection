<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Tests\Unit\Location;

use Lochmueller\LanguageDetection\Domain\Model\Dto\SiteConfiguration;
use Lochmueller\LanguageDetection\Tests\Unit\AbstractUnitTest;

abstract class AbstractLocationTestCase extends AbstractUnitTest
{
    protected function setUp(): void
    {
        $this->resetSingletonInstances = true;
        parent::setUp();
    }

    protected function getConfiguration(string $service, string $apiKey = ''): SiteConfiguration
    {
        return new SiteConfiguration(true, false, '', false, 307, '', 0, '', 0, '', 'After', 4, $service, $apiKey);
    }
}

<?php

declare(strict_types=1);

namespace Lochmueller\LanguageDetection\Location;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\RequestFactoryInterface;
use TYPO3\CMS\Core\Http\Client\GuzzleClientFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;

abstract class AbstractLocation implements LocationInterface
{
    public function __construct(protected RequestFactoryInterface $requestFactory) {}

    /**
     * Send a GET request and return the decoded JSON object or NULL, if the request fails.
     */
    protected function fetchJson(string $uri): ?\stdClass
    {
        try {
            $request = $this->requestFactory->createRequest('GET', $uri);
            $response = $this->getClient()->send($request, ['http_errors' => false]);
        } catch (GuzzleException) {
            return null;
        }

        if ($response->getStatusCode() !== 200) {
            return null;
        }

        $result = \json_decode((string)$response->getBody());

        return $result instanceof \stdClass ? $result : null;
    }

    protected function getClient(): ClientInterface
    {
        return GeneralUtility::makeInstance(GuzzleClientFactory::class)->getClient();
    }
}

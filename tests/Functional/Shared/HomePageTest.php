<?php

declare(strict_types=1);

namespace App\Tests\Functional\Shared;

use App\Shared\Http\RequestIdListener;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

final class HomePageTest extends WebTestCase
{
    public function testShouldRenderWelcomePageWithRequestIdHeader(): void
    {
        $client = self::createClient();
        $client->request('GET', '/');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Book appointments without the back-and-forth.');
        self::assertResponseHasHeader(RequestIdListener::HEADER_NAME);
    }

    public function testShouldPreserveValidIncomingRequestIdHeader(): void
    {
        $client = self::createClient();
        $client->request('GET', '/', server: [
            'HTTP_X_REQUEST_ID' => 'trace-id_123.abc',
        ]);

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame(RequestIdListener::HEADER_NAME, 'trace-id_123.abc');
    }

    public function testShouldReplaceInvalidIncomingRequestIdHeader(): void
    {
        $client = self::createClient();
        $client->request('GET', '/', server: [
            'HTTP_X_REQUEST_ID' => 'invalid id with spaces!',
        ]);

        self::assertResponseIsSuccessful();
        $requestId = $client->getResponse()->headers->get(RequestIdListener::HEADER_NAME);
        self::assertNotNull($requestId);
        self::assertNotSame('invalid id with spaces!', $requestId);
        self::assertMatchesRegularExpression('/^[a-f0-9]{16}$/', $requestId);
    }

    public function testShouldReturn404ForUnknownRoute(): void
    {
        $client = self::createClient();
        $client->request('GET', '/this-page-does-not-exist');

        self::assertResponseStatusCodeSame(Response::HTTP_NOT_FOUND);
    }
}

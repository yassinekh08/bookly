<?php

declare(strict_types=1);

namespace App\Tests\Functional\Shared;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ErrorPageTest extends WebTestCase
{
    public function testShouldExposeCustomErrorTemplates(): void
    {
        self::bootKernel();

        $twig = self::getContainer()->get('twig');

        self::assertTrue($twig->getLoader()->exists('bundles/TwigBundle/Exception/error404.html.twig'));
        self::assertTrue($twig->getLoader()->exists('bundles/TwigBundle/Exception/error500.html.twig'));
        self::assertTrue($twig->getLoader()->exists('bundles/TwigBundle/Exception/error.html.twig'));
    }
}

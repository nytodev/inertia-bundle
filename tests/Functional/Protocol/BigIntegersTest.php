<?php

declare(strict_types=1);

namespace Nytodev\InertiaBundle\Tests\Functional\Protocol;

use Nytodev\InertiaBundle\Testing\AssertableInertiaPage;
use Nytodev\InertiaBundle\Tests\Functional\FunctionalTestCase;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class BigIntegersTest extends FunctionalTestCase
{
    private const MARKER = '{"$bigint":"9223372036854775807"}';

    private KernelBrowser $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->client = self::createClient();
    }

    public function testXhrRequestEncodesUnsafeIntegersInPropsAndFlash(): void
    {
        $this->client->request('GET', '/test/big-integers', [], [], ['HTTP_X_INERTIA' => 'true']);

        $this->assertResponseIsSuccessful();
        $content = (string) $this->client->getResponse()->getContent();
        $this->assertStringContainsString('"order":{"id":'.self::MARKER.',"total":42}', $content);
        $this->assertStringContainsString('"flash":{"orderId":'.self::MARKER.'}', $content);
        $this->assertStringContainsString('"preserveBigIntegers":true', $content);
        $this->assertStringContainsString('"errors":{}', $content);
    }

    public function testHtmlRequestEmbedsEncodedPageObject(): void
    {
        $this->client->request('GET', '/test/big-integers');

        $this->assertResponseIsSuccessful();
        $content = (string) $this->client->getResponse()->getContent();
        $this->assertStringContainsString('"id":'.self::MARKER, $content);
        $this->assertStringContainsString('"preserveBigIntegers":true', $content);
    }

    public function testAssertableInertiaPageSeesOriginalIntegers(): void
    {
        $this->client->request('GET', '/test/big-integers', [], [], ['HTTP_X_INERTIA' => 'true']);

        AssertableInertiaPage::fromResponse($this->client->getResponse())
            ->where('order.id', \PHP_INT_MAX)
            ->where('order.total', 42);
    }
}

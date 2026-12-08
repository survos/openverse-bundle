<?php

declare(strict_types=1);

namespace Survos\OpenverseBundle\Tests;

use PHPUnit\Framework\TestCase;
use Survos\Kit\SurvosKitBundle;
use Survos\Openverse\MediaType;
use Survos\Openverse\OpenverseClient;
use Survos\OpenverseBundle\SurvosOpenverseBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpClient\Response\JsonMockResponse;
use Symfony\Component\HttpKernel\Kernel;

final class BundleTest extends TestCase
{
    public function testConfiguredClientInCompiledContainer(): void
    {
        $kernel = new OpenverseTestKernel('test', false);
        $kernel->boot();
        try {
            $container = $kernel->getContainer();
            self::assertSame([], $container->get('test.openverse')->sources(MediaType::Audio));
        } finally {
            $kernel->shutdown();
        }
    }

    public static function respond(string $method, string $url): JsonMockResponse
    {
        self::assertSame('GET', $method);
        self::assertSame('https://example.org/prefix/audio/stats/', $url);

        return new JsonMockResponse([]);
    }
}

final class OpenverseTestKernel extends Kernel
{
    public function registerBundles(): array
    {
        return [new FrameworkBundle(), new SurvosKitBundle(), new SurvosOpenverseBundle()];
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load(static function (ContainerBuilder $builder): void {
            $builder->loadFromExtension('framework', [
                'secret' => 'test',
                'http_client' => ['mock_response_factory' => 'test.openverse_responses'],
            ]);
            $builder->loadFromExtension('survos_openverse', ['base_uri' => 'https://example.org/prefix/']);
            $builder->register('test.openverse_responses', \Closure::class)
                ->setFactory([\Closure::class, 'fromCallable'])->setArguments([[BundleTest::class, 'respond']]);
            $builder->setAlias('test.openverse', OpenverseClient::class)->setPublic(true);
        });
    }

    public function getCacheDir(): string
    {
        return sys_get_temp_dir().'/survos-openverse-test-'.getmypid();
    }

    public function getLogDir(): string
    {
        return $this->getCacheDir().'/logs';
    }
}

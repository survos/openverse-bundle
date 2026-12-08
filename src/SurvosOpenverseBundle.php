<?php

declare(strict_types=1);

namespace Survos\OpenverseBundle;

use Survos\Kit\AbstractSurvosBundle;
use Survos\Kit\SurvosKitBundle;
use Survos\Openverse\OpenverseClient;
use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Kernel\RequiredBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

#[RequiredBundle(SurvosKitBundle::class)]
// Symfony\Component\HttpKernel\Bundle\Bundle <-- Flex auto-registration marker (see Survos\Kit\AbstractSurvosBundle)
final class SurvosOpenverseBundle extends AbstractSurvosBundle
{
    protected string $extensionAlias = 'survos_openverse';

    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->rootNode()->children()
            ->stringNode('base_uri')->defaultValue(OpenverseClient::BASE_URI)->end()
            ->stringNode('access_token')->defaultNull()->end()
        ->end();
    }

    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        parent::loadExtension($config, $container, $builder);
        $container->services()->set(OpenverseClient::class)
            ->factory([OpenverseClient::class, 'create'])
            ->args([service('http_client'), $config['base_uri'], $config['access_token']]);
    }
}

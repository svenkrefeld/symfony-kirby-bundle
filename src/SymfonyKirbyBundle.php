<?php

declare(strict_types=1);

namespace SvenKrefeld\SymfonyKirbyBundle;

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

class SymfonyKirbyBundle extends AbstractBundle
{
    public function configure(DefinitionConfigurator $definition): void
    {
        $definition->import('../config/definition.php');
    }

    /**
     * @param array<string, mixed> $config
     */
    public function loadExtension(
        array $config,
        ContainerConfigurator $container,
        ContainerBuilder $builder,
    ): void {
        $container->import('../config/services.php');

        $container->parameters()
            ->set('symfony_kirby.roots.content', $config['roots']['content'])
            ->set('symfony_kirby.roots.site', $config['roots']['site'])
            ->set('symfony_kirby.roots.storage', $config['roots']['storage'])
        ;
    }

    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}

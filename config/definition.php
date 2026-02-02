<?php

declare(strict_types=1);

use Symfony\Component\Config\Definition\Configurator\DefinitionConfigurator;

return static function (DefinitionConfigurator $definition): void {
    $definition->rootNode()
        ->children()
            ->arrayNode('roots')
                ->addDefaultsIfNotSet()
                ->children()
                    ->scalarNode('content')
                        ->defaultValue('%kernel.project_dir%/content')
                    ->end()
                    ->scalarNode('site')
                        ->defaultValue('%kernel.project_dir%/site')
                    ->end()
                    ->scalarNode('storage')
                        ->defaultValue('%kernel.project_dir%/var/kirby')
                    ->end()
                ->end()
            ->end()
        ->end()
    ;
};

<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use SvenKrefeld\SymfonyKirbyBundle\Controller\KirbyController;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
            ->autowire()
            ->autoconfigure()
    ;

    $services->set(KirbyController::class)
        ->tag('controller.service_arguments')
    ;
};

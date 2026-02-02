<?php

declare(strict_types=1);

use SvenKrefeld\SymfonyKirbyBundle\Controller\KirbyController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return static function (RoutingConfigurator $routes): void {
    $routes->import(KirbyController::class, 'attribute');
};

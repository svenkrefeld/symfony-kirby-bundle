<?php

declare(strict_types=1);

namespace SvenKrefeld\SymfonyKirbyBundle\Controller;

use Kirby\Cms\App as Kirby;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class KirbyController
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
        #[Autowire('%symfony_kirby.roots.content%')]
        private readonly string $contentRoot,
        #[Autowire('%symfony_kirby.roots.site%')]
        private readonly string $siteRoot,
        #[Autowire('%symfony_kirby.roots.storage%')]
        private readonly string $storageRoot,
    ) {
    }

    #[Route(
        path: '/{path}',
        name: 'kirby_catchall',
        requirements: ['path' => '.*'],
        defaults: ['path' => ''],
        priority: -1000
    )]
    public function __invoke(Request $request, string $path): Response
    {
        $kirby = new Kirby([
            'roots' => [
                'index' => $this->projectDir.'/public',
                'base' => $this->projectDir.'/public',
                'content' => $this->contentRoot,
                'site' => $this->siteRoot,
                'storage' => $this->storageRoot,
                'accounts' => $this->storageRoot.'/accounts',
                'cache' => $this->storageRoot.'/cache',
                'sessions' => $this->storageRoot.'/sessions',
            ],
        ]);

        $kirbyResponse = $kirby->render();

        if (null === $kirbyResponse) {
            return new Response('Not Found', Response::HTTP_NOT_FOUND);
        }

        $headers = $kirbyResponse->headers();
        $headers['Content-Type'] = $kirbyResponse->type().'; charset='.$kirbyResponse->charset();

        return new Response(
            $kirbyResponse->body(),
            $kirbyResponse->code(),
            $headers
        );
    }
}

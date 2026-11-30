<?php
declare(strict_types=1);
namespace Service;

use Module\SEO\Domain\Middleware\OptionMiddleware;
use Zodream\Infrastructure\Contracts\Http\Input;
use Zodream\Service\Http\Kernel;
use Zodream\Service\Middleware\CSRFMiddleware;
use Zodream\Service\Middleware\CacheMiddleware;
use Zodream\Service\Middleware\CORSMiddleware;
use Zodream\Service\Middleware\DomainMiddleware;
use Zodream\Service\Middleware\GZIPMiddleware;
use Zodream\Infrastructure\Pool\RedisPool;
use Zodream\Infrastructure\Queue\QueuePool;
use Zodream\Infrastructure\Sync\Lock;
use Module\OpenPlatform\Domain\Platform;
use Zodream\Infrastructure\Contracts\Response\JsonResponse;
use Zodream\Route\Response\Rest;
use Zodream\Domain\Access\JWTAuth;

class HttpKernel extends Kernel {

    protected array $middleware = [
        GZIPMiddleware::class,
        DomainMiddleware::class,
    ];

    private array $mvcMiddleware = [
        CacheMiddleware::class,
        CSRFMiddleware::class,
        OptionMiddleware::class
    ];

    private array $restMiddleware = [
        CORSMiddleware::class
    ];

    public function bootstrap(): void {
        parent::bootstrap();
        $this->app->singletonIf(RedisPool::class);
        $this->app->singletonIf(QueuePool::class);
        $this->app->singletonIf(Lock::class);
        /** @var Input $input */
        $input = $this->app->make('request');
        $path = $input->routePath();
        if (Platform::isRestApi($path)) {
            $this->middleware = array_merge($this->middleware, $this->restMiddleware);
            $this->app->scoped('auth', JWTAuth::class);
            $this->app->scoped(JsonResponse::class, Rest::class);
        } else {
            $this->middleware = array_merge($this->middleware, $this->mvcMiddleware);
        }
        // 中间件判断是否登录请在此之后插入
        if ($this->app->make('app.module') !== 'Home') {
            return;
        }
        $counterCls = 'Module\Counter\Domain\Middleware\CounterMiddleware';
        if (class_exists($counterCls)) {
            $this->middleware[] = $counterCls;
        }
    }

    protected function getOpenPath(): string {
        $cls = 'Module\OpenPlatform';
        $routes = config('route.modules', []);
        foreach ($routes as $path => $module) {
            if (str_starts_with($module, $cls)) {
                return $path;
            }
        }
        return '';
    }
}
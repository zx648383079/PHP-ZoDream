<?php
declare(strict_types=1);
namespace Service;

use Module\SEO\Domain\Middleware\OptionMiddleware;
use Zodream\Infrastructure\Contracts\Http\Input;
use Zodream\Service\Http\Kernel;
use Zodream\Service\Middleware\CSRFMiddleware;
use Zodream\Infrastructure\Pool\RedisPool;
use Zodream\Infrastructure\Queue\QueuePool;
use Zodream\Infrastructure\Sync\Lock;

class HttpKernel extends Kernel {

    public function bootstrap(): void {
        parent::bootstrap();
        $this->app->singletonIf(RedisPool::class);
        $this->app->singletonIf(QueuePool::class);
        $this->app->singletonIf(Lock::class);
        /** @var Input $input */
        $input = $this->app->make('request');
        if ($this->isOpenCSRF($input->routePath())) {
            $this->middleware[] = CSRFMiddleware::class;
        }
        $this->middleware[] = OptionMiddleware::class;
        // 中间件判断是否登录请在此之后插入
        if ($this->app->make('app.module') !== 'Home') {
            return;
        }
        $counterCls = 'Module\Counter\Domain\Middleware\CounterMiddleware';
        if (class_exists($counterCls)) {
            $this->middleware[] = $counterCls;
        }
    }

    protected function isOpenCSRF(string $path): bool {
        if ($this->app->make('app.module') !== 'Home') {
            return true;
        }
        $openPath = 'open'; //$this->getOpenPath();
        return empty($openPath) || !str_starts_with($path, $openPath);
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
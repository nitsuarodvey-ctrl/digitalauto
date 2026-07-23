<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    /**
     * @param array<string, mixed> $data
     */
    protected function view(string $viewPath, array $data = []): void
    {
        $viewFile = BASE_PATH . '/resources/views/' . $viewPath . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View bulunamadi: {$viewPath}");
        }

        extract($data, EXTR_SKIP);
        require $viewFile;
    }

    /**
     * Bir view'i belirtilen layout icine gomerek render eder.
     * Layout dosyasi $content degiskenini basar.
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $layout, string $view, array $data = []): void
    {
        $viewFile = BASE_PATH . '/resources/views/' . $view . '.php';
        $layoutFile = BASE_PATH . '/resources/views/' . $layout . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View bulunamadi: {$view}");
        }
        if (!is_file($layoutFile)) {
            throw new \RuntimeException("Layout bulunamadi: {$layout}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    protected function json(mixed $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}

<?php

declare(strict_types=1);

namespace Rore\Http;

final class Template
{
    public function __construct(readonly string $viewPath, readonly array $data = []) {}


    public function render(array $data = []): string
    {
        $viewPath = stream_resolve_include_path($this->viewPath);

        if ($viewPath === false || !file_exists($viewPath)) {
            return "View not found: {$this->viewPath}";
        }

        extract(array_merge($this->data, $data));

        ob_start();
        
        try {
            require $viewPath;
            return ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }
}

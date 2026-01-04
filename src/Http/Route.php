<?php

declare(strict_types=1);

namespace Rore\Http;

#[\Attribute(\Attribute::TARGET_METHOD)]
class Route
{
    public function __construct(
        public readonly string $name,
        public readonly string $method,
        public readonly string $path,
    ) {
    }
}
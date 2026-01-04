<?php

declare(strict_types=1);

namespace Rore\Console;

#[\Attribute(\Attribute::TARGET_METHOD)]
class Command
{
    public function __construct(
        public readonly string $name,
        public readonly string $description,
    ) {
    }
}

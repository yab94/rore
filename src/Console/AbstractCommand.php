<?php

declare(strict_types=1);

namespace Rore\Console;

use Rore\Console\Terminal;

abstract class AbstractCommand
{
    public function __construct(readonly Terminal $terminal) {}
}
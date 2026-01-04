<?php

namespace Rore\Console;

use Rore\Console\Terminal;

abstract class AbstractCommand
{
    public function __construct(readonly Terminal $terminal) {}
}
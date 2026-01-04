<?php

declare(strict_types=1);

namespace Rore;

abstract class AbstractModule
{
    abstract public function getControllers(): array;
    abstract public function getCommands(): array;
}
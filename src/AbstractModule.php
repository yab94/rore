<?php

namespace Rore;

abstract class AbstractModule
{
    abstract public function getControllers(): array;
    abstract public function getCommands(): array;
}
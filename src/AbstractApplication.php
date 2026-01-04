<?php

namespace Rore;

abstract class AbstractApplication
{
    public function __construct(readonly array $server) {}
    abstract public function run(): void;
    abstract public function registerModule(AbstractModule $module): void;
    abstract static public function fromGlobals(): static;
}
<?php

declare(strict_types=1);

namespace Rore\Http;

abstract class AbstractController
{
    public function __construct(readonly Router $router) {}
}
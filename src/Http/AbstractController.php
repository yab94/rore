<?php

namespace Rore\Http;

abstract class AbstractController
{
    public function __construct(readonly Router $router) {}
}
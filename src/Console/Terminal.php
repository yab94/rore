<?php

namespace Rore\Console;

use Rore\AbstractApplication;
use Rore\AbstractModule;

final class Terminal extends AbstractApplication
{
    private array $commands = [];
    private array $handlers = [];

    static public function fromGlobals(): static
    {
        return new static($_SERVER);
    }

    public function registerModule(AbstractModule $module): void
    {
        foreach($module->getCommands() as $command) {
            $reflection = new \ReflectionClass($command);
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $attributes = $method->getAttributes(Command::class);
                foreach ($attributes as $attribute) {
                    $this->addCommand($attribute->newInstance(), $method);
                }
            }
        }
    }

    private function addCommand(Command $command, \ReflectionMethod $method): void
    {
        $commandName = $command->name ?? $this->getDefaultCommandName($method);

        $this->commands[$commandName] = $commandName;
        $this->handlers[$commandName] = $method;
    }

    private function getDefaultCommandName(\ReflectionMethod $method): string
    {
        return $method->getDeclaringClass()->getName().'.'.$method->getName();
    }

    public function run(): void
    {
        $args = $_SERVER['argv'] ?? [];
        array_shift($args); // Remove script name

        if (empty($args)) {
            echo "No command provided.\n";
            return;
        }

        $commandName = array_shift($args);

        if (!isset($this->commands[$commandName])) {
            echo "Command '$commandName' not found.\n";
            return;
        }

        $handlerMethod = $this->handlers[$this->commands[$commandName]];
        $controllerClass = $handlerMethod->getDeclaringClass()->getName();
        $controller = new $controllerClass($this);
        $handlerMethod->invokeArgs($controller, $args);
    }
}
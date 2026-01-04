<?php

namespace Rore\Tests\Console;

use PHPUnit\Framework\TestCase;
use Rore\Console\Command;

class CommandTest extends TestCase
{
    public function testCommandCreation(): void
    {
        $command = new Command(
            name: 'test:run',
            description: 'Run tests'
        );

        $this->assertEquals('test:run', $command->name);
        $this->assertEquals('Run tests', $command->description);
    }

    public function testCommandIsAttribute(): void
    {
        $reflection = new \ReflectionClass(Command::class);
        $attributes = $reflection->getAttributes();

        $this->assertCount(1, $attributes);
        $this->assertEquals(\Attribute::class, $attributes[0]->getName());
    }
}

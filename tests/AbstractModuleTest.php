<?php

namespace Rore\Tests;

use PHPUnit\Framework\TestCase;
use Rore\AbstractModule;

class AbstractModuleTest extends TestCase
{
    public function testModuleImplementation(): void
    {
        $module = new class extends AbstractModule {
            public function getControllers(): array
            {
                return ['Controller1', 'Controller2'];
            }

            public function getCommands(): array
            {
                return ['Command1', 'Command2'];
            }
        };

        $this->assertCount(2, $module->getControllers());
        $this->assertCount(2, $module->getCommands());
        $this->assertEquals(['Controller1', 'Controller2'], $module->getControllers());
        $this->assertEquals(['Command1', 'Command2'], $module->getCommands());
    }
}

<?php

namespace Rore\Tests\Console;

use PHPUnit\Framework\TestCase;
use Rore\Console\Terminal;
use Rore\Console\Command;
use Rore\Console\AbstractCommand;
use Rore\AbstractModule;

class TerminalTest extends TestCase
{
    public function testFromGlobals(): void
    {
        $_SERVER['argv'] = ['console.php'];

        $terminal = Terminal::fromGlobals();

        $this->assertInstanceOf(Terminal::class, $terminal);
    }

    public function testNoCommandProvided(): void
    {
        $_SERVER['argv'] = ['console.php'];

        $terminal = new Terminal(['argv' => ['console.php']]);

        $this->expectOutputString("No command provided.\n");
        $terminal->run();
    }

    public function testCommandNotFound(): void
    {
        $_SERVER['argv'] = ['console.php', 'unknown:command'];

        $terminal = new Terminal(['argv' => ['console.php', 'unknown:command']]);

        $this->expectOutputString("Command 'unknown:command' not found.\n");
        $terminal->run();
    }

    public function testRegisterModuleAndRunCommand(): void
    {
        $_SERVER['argv'] = ['console.php', 'test:hello'];

        $terminal = new Terminal(['argv' => ['console.php', 'test:hello']]);

        $module = new class extends AbstractModule {
            public function getControllers(): array
            {
                return [];
            }

            public function getCommands(): array
            {
                return [TestCommand::class];
            }
        };

        $terminal->registerModule($module);

        $this->expectOutputString('Hello from test command');
        $terminal->run();
    }

    public function testCommandWithArguments(): void
    {
        $_SERVER['argv'] = ['console.php', 'test:greet', 'World'];

        $terminal = new Terminal(['argv' => ['console.php', 'test:greet', 'World']]);

        $module = new class extends AbstractModule {
            public function getControllers(): array
            {
                return [];
            }

            public function getCommands(): array
            {
                return [TestCommand::class];
            }
        };

        $terminal->registerModule($module);

        $this->expectOutputString('Hello World');
        $terminal->run();
    }
}

class TestCommand extends AbstractCommand
{
    #[Command(name: 'test:hello', description: 'Test hello command')]
    public function hello(): void
    {
        echo 'Hello from test command';
    }

    #[Command(name: 'test:greet', description: 'Greet someone')]
    public function greet(string $name): void
    {
        echo "Hello $name";
    }
}

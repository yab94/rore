<?php

declare(strict_types=1);

namespace Rore;

abstract class AbstractApplication
{
    public function __construct(
        readonly array $server,
        readonly ?\Closure $exceptionHandler = null,
    ) {
        $this->registerErrorHandler();
    }
    
    abstract public function run(): void;
    abstract public function registerModule(AbstractModule $module): void;
    abstract static public function fromGlobals(): static;
    
    private function registerErrorHandler(): void
    {
        set_error_handler(function (int $severity, string $message, string $file, int $line) {
            if (!(error_reporting() & $severity)) {
                return false;
            }
            throw new \ErrorException($message, 0, $severity, $file, $line);
        });
        
        $handler = $this->exceptionHandler ?? function (\Throwable $e) {
            error_log(sprintf(
                "[%s] %s in %s:%d",
                get_class($e),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            ));
            
            http_response_code(500);
            echo "Internal Server Error";
            exit(1);
        };
        
        set_exception_handler($handler);
    }
}
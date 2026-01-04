<?php

namespace Rore\Tests\Http;

use PHPUnit\Framework\TestCase;
use Rore\Http\Template;

class TemplateTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        $this->tempDir = sys_get_temp_dir() . '/rore_tests_' . uniqid();
        mkdir($this->tempDir);
    }

    protected function tearDown(): void
    {
        if (is_dir($this->tempDir)) {
            array_map('unlink', glob("$this->tempDir/*"));
            rmdir($this->tempDir);
        }
    }

    public function testRenderSimpleTemplate(): void
    {
        $viewPath = $this->tempDir . '/test.php';
        file_put_contents($viewPath, '<h1>Hello World</h1>');

        $template = new Template($viewPath);
        $output = $template->render();

        $this->assertEquals('<h1>Hello World</h1>', $output);
    }

    public function testRenderTemplateWithData(): void
    {
        $viewPath = $this->tempDir . '/test.php';
        file_put_contents($viewPath, '<h1>Hello <?= $name ?></h1>');

        $template = new Template($viewPath, ['name' => 'World']);
        $output = $template->render();

        $this->assertEquals('<h1>Hello World</h1>', $output);
    }

    public function testRenderTemplateWithOverrideData(): void
    {
        $viewPath = $this->tempDir . '/test.php';
        file_put_contents($viewPath, '<h1>Hello <?= $name ?></h1>');

        $template = new Template($viewPath, ['name' => 'World']);
        $output = $template->render(['name' => 'PHP']);

        $this->assertEquals('<h1>Hello PHP</h1>', $output);
    }

    public function testRenderNonExistentTemplate(): void
    {
        $template = new Template('/non/existent/file.php');
        $output = $template->render();

        $this->assertStringContainsString('View not found', $output);
    }

    public function testRenderTemplateWithMultipleVariables(): void
    {
        $viewPath = $this->tempDir . '/test.php';
        file_put_contents($viewPath, '<p><?= $title ?> - <?= $content ?></p>');

        $template = new Template($viewPath, [
            'title' => 'Test',
            'content' => 'Content'
        ]);
        $output = $template->render();

        $this->assertEquals('<p>Test - Content</p>', $output);
    }
}

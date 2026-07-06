<?php

namespace GlamourMakeup\Tests;

use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class SyntaxTest extends TestCase
{
    private array $phpFiles = [];

    protected function setUp(): void
    {
        $root = dirname(__DIR__);
        $excludeDirs = ['vendor', '.git', 'node_modules', 'tests', 'assets'];

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root)
        );

        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $path = $file->getRealPath();
                $shouldExclude = false;
                foreach ($excludeDirs as $dir) {
                    if (str_contains($path, DIRECTORY_SEPARATOR . $dir . DIRECTORY_SEPARATOR)) {
                        $shouldExclude = true;
                        break;
                    }
                }
                if (!$shouldExclude) {
                    $this->phpFiles[] = $path;
                }
            }
        }
    }

    public function testAllPhpFilesHaveValidSyntax(): void
    {
        $invalidFiles = [];

        foreach ($this->phpFiles as $file) {
            $relativePath = str_replace(dirname(__DIR__) . DIRECTORY_SEPARATOR, '', $file);
            $output = [];
            $exitCode = 0;

            exec("php -l \"" . $file . "\" 2>&1", $output, $exitCode);

            if ($exitCode !== 0) {
                $invalidFiles[] = $relativePath . ': ' . implode(' ', $output);
            }
        }

        $this->assertEmpty(
            $invalidFiles,
            "PHP syntax errors found in:\n" . implode("\n", $invalidFiles)
        );
    }

    public function testPhpFilesCount(): void
    {
        $this->assertGreaterThan(0, count($this->phpFiles), 'No PHP files found to test');
    }
}

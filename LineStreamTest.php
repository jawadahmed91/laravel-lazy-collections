<?php

declare(strict_types=1);

namespace LaravelExamples\LazyCollections\Tests;

use LaravelExamples\LazyCollections\LineStream;
use Illuminate\Support\LazyCollection;
use RuntimeException;
use PHPUnit\Framework\TestCase;

final class LineStreamTest extends TestCase
{
    public function test_streams_and_preserves_empty_lines(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'laravel-lines');
        try {
            file_put_contents($path, "first\r\n\nlast");
            self::assertSame(['first', '', 'last'], (new LineStream())->lines($path)->all());
        } finally {
            unlink($path);
        }
    }
}

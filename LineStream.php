<?php

declare(strict_types=1);

namespace LaravelExamples\LazyCollections;

use Illuminate\Support\LazyCollection;
use RuntimeException;

final class LineStream
{
    public function lines(string $path): LazyCollection
    {
        return LazyCollection::make(static function () use ($path) {
            $handle = fopen($path, 'rb');

            if ($handle === false) {
                throw new RuntimeException('Cannot open input file.');
            }

            try {
                while (($line = fgets($handle)) !== false) {
                    yield rtrim($line, "\r\n");
                }
            } finally {
                fclose($handle);
            }
        });
    }
}

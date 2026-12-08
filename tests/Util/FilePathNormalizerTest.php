<?php

namespace Tests\Util;

use BookStack\Util\FilePathNormalizer;
use League\Flysystem\PathTraversalDetected;
use PHPUnit\Framework\TestCase;

class FilePathNormalizerTest extends TestCase
{
    public function test_normalize_throws_if_traversal_attempted()
    {
        $badPaths = [
            '../../cat.png',
            'cat/beans/../../../cat.png',
            'cat/beans/../hello/../../../cat.png',
            '..\\..\\evil.php',
            '..\\cat.png',
            '../.',
            './..',
            'a/../..',
            'a//../../b',
            '..',
            '/..',
        ];

        foreach ($badPaths as $badPath) {
            $e = null;
            try {
                FilePathNormalizer::normalize($badPath);
            } catch (\Exception $exception) {
                $e = $exception;
            }

            $this->assertInstanceOf(PathTraversalDetected::class, $e, "Failed asserting that input path [$badPath] throws a PathTraversalDetected exception.");
        }
    }

    public function test_normalize_normalizes_paths()
    {
        $expectedByInput = [
            'cat/beans/../../cat.png' => 'cat.png',
            './beans.png' => 'beans.png',
            '/beans.png' => 'beans.png',
            './a/../dog.png' => 'dog.png',
            '/a/../dog.png' => 'dog.png',
            'cat\\beans.png' => 'cat/beans.png',
            'a//b//' => 'a/b',
            '///a///b//' => 'a/b',
            'cat / dog.png' => 'cat / dog.png',
            '\\\\server\\share\\evil' => 'server/share/evil',
            '' => '',
            '/' => '',
            './' => '',
            'a/..' => '',
            'a/../' => '',
            'a/./../b' => 'b',
        ];

        foreach ($expectedByInput as $input => $expected) {
            $output = FilePathNormalizer::normalize($input);
            $this->assertEquals($expected, $output);
            $this->assertStringNotContainsString('..', $output);
        }
    }
}

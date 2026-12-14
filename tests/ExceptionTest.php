<?php

declare(strict_types=1);

namespace Usarise\IdenticonTests;

use PHPUnit\Framework\TestCase;
use Usarise\Identicon\Exception\{IdenticonExceptionInterface, InvalidArgumentException, RuntimeException};

final class ExceptionTest extends TestCase {
    public function testInvalidArgumentException(): void {
        $exception = new InvalidArgumentException();

        $this->assertInstanceOf(IdenticonExceptionInterface::class, $exception);
        $this->assertInstanceOf(\InvalidArgumentException::class, $exception);
    }

    public function testRuntimeException(): void {
        $exception = new RuntimeException();

        $this->assertInstanceOf(IdenticonExceptionInterface::class, $exception);
        $this->assertInstanceOf(\RuntimeException::class, $exception);
    }
}

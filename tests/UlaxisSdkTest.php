<?php

declare(strict_types=1);

namespace Ulaksoft\Sdk\Tests;

use PHPUnit\Framework\TestCase;
use Ulaksoft\Sdk\UlaksoftSdk;

final class UlaksoftSdkTest extends TestCase
{
    public function test_ping_returns_pong(): void
    {
        $sdk = new UlaksoftSdk();
        $this->assertSame('pong', $sdk->ping());
    }
}
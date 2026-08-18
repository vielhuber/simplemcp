<?php
declare(strict_types=1);

namespace vielhuber\simplemcp\tests;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use vielhuber\simplemcp\simplemcp;

final class Test extends TestCase
{
    public function testTotpGenerationMatchesTheStandard(): void
    {
        $server = (new ReflectionClass(simplemcp::class))->newInstanceWithoutConstructor();
        $token = (new ReflectionMethod(simplemcp::class, 'computeTotp'))->invoke(
            $server,
            'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ',
            1
        );

        $this->assertSame('287082', $token);
    }
}

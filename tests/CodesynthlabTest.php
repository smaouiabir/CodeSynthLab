<?php
/**
 * Tests for CodeSynthLab
 */

use PHPUnit\Framework\TestCase;
use Codesynthlab\Codesynthlab;

class CodesynthlabTest extends TestCase {
    private Codesynthlab $instance;

    protected function setUp(): void {
        $this->instance = new Codesynthlab(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Codesynthlab::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

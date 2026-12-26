<?php
/**
 * Tests for ArgonArvi
 */

use PHPUnit\Framework\TestCase;
use Argonarvi\Argonarvi;

class ArgonarviTest extends TestCase {
    private Argonarvi $instance;

    protected function setUp(): void {
        $this->instance = new Argonarvi(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Argonarvi::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

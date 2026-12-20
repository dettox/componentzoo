<?php
/**
 * Tests for componentzoo
 */

use PHPUnit\Framework\TestCase;
use Componentzoo\Componentzoo;

class ComponentzooTest extends TestCase {
    private Componentzoo $instance;

    protected function setUp(): void {
        $this->instance = new Componentzoo(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Componentzoo::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

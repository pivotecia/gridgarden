<?php
/**
 * Tests for gridgarden
 */

use PHPUnit\Framework\TestCase;
use Gridgarden\Gridgarden;

class GridgardenTest extends TestCase {
    private Gridgarden $instance;

    protected function setUp(): void {
        $this->instance = new Gridgarden(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Gridgarden::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

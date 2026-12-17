<?php
/**
 * Tests for NeuralNFTMetadata
 */

use PHPUnit\Framework\TestCase;
use Neuralnftmetadata\Neuralnftmetadata;

class NeuralnftmetadataTest extends TestCase {
    private Neuralnftmetadata $instance;

    protected function setUp(): void {
        $this->instance = new Neuralnftmetadata(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralnftmetadata::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}

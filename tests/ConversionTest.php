<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Conversion.php';

class ConversionTest extends TestCase 
{
    // Test valid cm_to_m
    public function testCmToMValid() {
        $c = new Conversion();
        $this->assertEquals(1.5, $c->cm_to_m(150));
    }

    // Test invalid cm_to_m
    public function testCmToMInvalid() {
        $c = new Conversion();
        $this->assertEquals("Input tidak valid", $c->cm_to_m("seratus"));
    }

    // Test valid hours_to_minutes
    public function testHoursToMinutesValid() {
        $c = new Conversion();
        $this->assertEquals(120, $c->hours_to_minutes(2));
    }

    // Test invalid hours_to_minutes
    public function testHoursToMinutesInvalid() {
        $c = new Conversion();
        $this->assertEquals("Input tidak valid", $c->hours_to_minutes("dua"));
    }
}

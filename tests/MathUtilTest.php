<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../math.util.php';

class MathUtilTest extends TestCase
{
    public function test_sumArray_valid_input()
    {
        $math = new MathUtil();
        $result = $math->sumArray([5, 5, 5]);

        $this->assertEquals(15, $result);

        $math = new MathUtil();
        $result = $math->sumArray([-10, -5, -15]);

        $this->assertEquals(-30, $result);
    }

    public function test_sumArray_empty_array()
    {
        $math = new MathUtil();
        $result = $math->sumArray([]);

        $this->assertEquals(0, $result);
    }

    public function test_sumArray_invalid_input()
    {
        $math = new MathUtil();
        $result = $math->sumArray("[bukan array]");

        $this->assertEquals("Input tidak valid", $result);
                $math = new MathUtil();
        $result = $math->sumArray([10, "20", 5]);

        // Karena "20" dianggap numeric → 20
        $this->assertEquals(35, $result);
        
        $math = new MathUtil();
        $result = $math->sumArray([1.5, 2.5, 3]);

        $this->assertEquals(7.0, $result);
    }
        
 
}

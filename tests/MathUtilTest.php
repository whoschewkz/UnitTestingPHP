<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../math.util.php';

class MathUtilTest extends TestCase
{
    public function test_sumArray_valid_input()
    {
        $math = new MathUtil();
        $result = $math->sumArray([1, 2, 3, 4]);

        $this->assertEquals(10, $result);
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
        $result = $math->sumArray("bukan array");

        $this->assertEquals("Input tidak valid", $result);
    }
}

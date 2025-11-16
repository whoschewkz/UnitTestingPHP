<?php

class MathUtil
{
    public function sumArray($arr)
    {
        if (!is_array($arr)) {
            return "Input tidak valid";
        }
        return array_sum($arr);
    }
}

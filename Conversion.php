<?php

class Conversion
{
    public function cm_to_m($cm)
    {
        if (!is_numeric($cm)) {
            return "Input tidak valid";
        }
        return $cm / 100;
    }

    public function hours_to_minutes($hours)
    {
        if (!is_numeric($hours)) {
            return "Input tidak valid";
        }
        return $hours * 60;
    }
}

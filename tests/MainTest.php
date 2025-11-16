<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../TextAnalyzer.php';
require_once __DIR__ . '/../Conversion.php';
require_once __DIR__ . '/../Math.Util.php';

class MainTest extends TestCase
{
    // 1. countSentences()
    public function testCountSentencesValid()
    {
        $ta = new TextAnalyzer();
        $this->assertEquals(2, $ta->countSentences("Hello world. How are you?"));
    }

    public function testCountSentencesEmpty()
    {
        $ta = new TextAnalyzer();
        $this->assertEquals(0, $ta->countSentences(""));
    }

    // 2. countParagraphs()
    public function testCountParagraphsValid()
    {
        $ta = new TextAnalyzer();
        $text = "Paragraph one.\nParagraph two.";
        $this->assertEquals(2, $ta->countParagraphs($text));
    }

    // 3. countCharacters()
    public function testCountCharactersValid()
    {
        $ta = new TextAnalyzer();
        $this->assertEquals(5, $ta->countCharacters("Hello"));
    }

    // 4. cm_to_m()
    public function testCmToMValid()
    {
        $cv = new Conversion();
        $this->assertEquals(1.5, $cv->cm_to_m(150));
    }

    // 5. hours_to_minutes()
    public function testHoursToMinutesValid()
    {
        $cv = new Conversion();
        $this->assertEquals(120, $cv->hours_to_minutes(2));
    }

    // 6. sumArray()
    public function testSumArrayValid()
    {
        $mu = new MathUtil();
        $this->assertEquals(15, $mu->sumArray([5, 5, 5]));
    }
}

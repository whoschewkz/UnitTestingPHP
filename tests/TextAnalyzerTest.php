<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../textanalyzer.php';

class TextAnalyzerTest extends TestCase
{
    /** ======================
     *  TEST countSentences()
     *  ====================== */
    public function test_countSentences_valid()
    {
        $ta = new TextAnalyzer();
        $text = "Hello world.How are you?";
        $result = $ta->countSentences($text);

        $this->assertEquals(2, $result);
    }

    public function test_countSentences_empty()
    {
        $ta = new TextAnalyzer();
        $result = $ta->countSentences("");

        $this->assertEquals(0, $result);
    }

    public function test_countSentences_invalid_input()
    {
        $ta = new TextAnalyzer();
        $result = $ta->countSentences(12345);

        $this->assertEquals(0, $result);

        $ta = new TextAnalyzer();
        $text = "Hello world.. How are you?";
        $result = $ta->countSentences($text);

        // ".." dihitung 1, "?" dihitung 1 → total 2
        $this->assertEquals(2, $result);

        $ta = new TextAnalyzer();
        $text = "Wow!!! Really???";
        $result = $ta->countSentences($text);

        // "!!!" = 1, "???" = 1  → total 2
        $this->assertEquals(2, $result);

    }


    /** =======================
     *  TEST countParagraphs()
     *  ======================= */
    public function test_countParagraphs_valid()
    {
        $ta = new TextAnalyzer();
        $text = "Ini paragraf pertama.\nIni paragraf kedua.";
        $result = $ta->countParagraphs($text);

        $this->assertEquals(2, $result);
    }

    public function test_countParagraphs_empty()
    {
        $ta = new TextAnalyzer();
        $result = $ta->countParagraphs("");

        $this->assertEquals(0, $result);
    }

    public function test_countParagraphs_invalid_input()
    {
        $ta = new TextAnalyzer();
        $result = $ta->countParagraphs(999);

        $this->assertEquals(0, $result);

        $ta = new TextAnalyzer();
        $text = "\n\n\n";
        $result = $ta->countParagraphs($text);

        $this->assertEquals(0, $result);
    }

    /** ==========================
     *  TEST countCharacters()
     *  ========================== */
    public function test_countCharacters_valid()
    {
        $ta = new TextAnalyzer();
        $result = $ta->countCharacters("Hello");

        $this->assertEquals(5, $result);
    }

    public function test_countCharacters_empty()
    {
        $ta = new TextAnalyzer();
        $result = $ta->countCharacters("");

        $this->assertEquals(0, $result);
    }

    public function test_countCharacters_invalid_input()
    {
        $ta = new TextAnalyzer();
        $result = $ta->countCharacters(["array"]);

        $this->assertEquals("Input tidak valid", $result);
    }
}

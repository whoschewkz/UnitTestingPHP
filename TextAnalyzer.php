<?php

class TextAnalyzer
{
    public function countSentences($text)
    {
        if (!is_string($text) || trim($text) === "") {
            return 0;
        }

        preg_match_all('/[.?!]+/', $text, $matches);
        return count($matches[0]);
    }

    public function countParagraphs($text)
    {
        if (!is_string($text) || trim($text) === "") {
            return 0;
        }

        $paragraphs = preg_split('/\n+/', trim($text));
        return count($paragraphs);
    }

    public function countCharacters($text)
    {
        if (!is_string($text)) {
            return "Input tidak valid";
        }
        return strlen($text);
    }
}

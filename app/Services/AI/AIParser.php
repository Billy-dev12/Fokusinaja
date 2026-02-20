<?php

namespace App\Services\AI;

class AIParser
{
    public function parseJson(string $content, $default = [])
    {
        try {
            // Clean up markdown code blocks
            $cleanContent = preg_replace('/```(?:json)?\s*/', '', $content);
            $cleanContent = trim($cleanContent);

            $data = json_decode($cleanContent, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                return $data;
            }
        } catch (\Exception $e) {
            // Log::warning("JSON Parsing failed: " . $e->getMessage());
        }

        return $default;
    }

    public function parseText(string $content): string
    {
        return trim(str_replace(['"', "'"], '', $content));
    }
}

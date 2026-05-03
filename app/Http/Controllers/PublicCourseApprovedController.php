<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicCourseApprovedController extends Controller
{
    public function economiaCriativaGestaoProjetos(): View
    {
        $path = resource_path('data/aprovados-economia-criativa-gestao-projetos.json');
        $approved = [];
        if (is_readable($path)) {
            $decoded = json_decode((string) file_get_contents($path), true);
            $approved = is_array($decoded) ? $decoded : [];
            $approved = array_map(function (array $row): array {
                if (isset($row['name']) && is_string($row['name'])) {
                    $row['name'] = self::normalizeDisplayName($row['name']);
                }

                return $row;
            }, $approved);
        }

        return view('public.aprovados-economia-criativa', [
            'title' => __('public_aprovados.economia_criativa_page_title'),
            'approved' => $approved,
        ]);
    }

    /**
     * Turn all-caps or all-lowercase names (e.g. from spreadsheets) into title
     * case without altering names that already mix upper and lower case.
     */
    private static function normalizeDisplayName(string $name): string
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            return $name;
        }

        if (! preg_match('/\p{L}/u', $trimmed)) {
            return $trimmed;
        }

        $hasLower = (bool) preg_match('/\p{Ll}/u', $trimmed);
        $hasUpper = (bool) preg_match('/\p{Lu}/u', $trimmed);

        if ($hasLower && $hasUpper) {
            return $trimmed;
        }

        return mb_convert_case(mb_strtolower($trimmed, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }
}

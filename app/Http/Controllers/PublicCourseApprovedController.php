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
        }

        return view('public.aprovados-economia-criativa', [
            'title' => __('public_aprovados.economia_criativa_page_title'),
            'approved' => $approved,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ManualController extends Controller
{
    protected array $pages = [
        '' => ['file' => 'MANUAL-INDICE', 'title' => 'Manual do Usuário'],
        'estudante' => ['file' => 'MANUAL-ESTUDANTE', 'title' => 'Manual do Estudante'],
        'professor' => ['file' => 'MANUAL-PROFESSOR', 'title' => 'Manual do Professor'],
        'configuracoes' => ['file' => 'MANUAL-CONFIGURACOES', 'title' => 'Configurações e Acessibilidade'],
        'faq' => ['file' => 'MANUAL-FAQ', 'title' => 'Dúvidas Frequentes'],
    ];

    public function index()
    {
        return $this->render('');
    }

    public function page(string $slug)
    {
        if (! array_key_exists($slug, $this->pages)) {
            abort(404);
        }

        return $this->render($slug);
    }

    protected function render(string $slug): View
    {
        $page = $this->pages[$slug];
        $manualPath = base_path('docs/'.$page['file'].'.md');

        $content = file_exists($manualPath)
            ? $this->addHeadingIds(Str::markdown(File::get($manualPath)))
            : '<p>Conteúdo não encontrado.</p>';

        return view('manual.layout', [
            'content' => $content,
            'title' => $page['title'],
            'currentPage' => $slug,
            'pages' => $this->pages,
        ]);
    }

    /**
     * Adiciona IDs aos headings para que os links âncora funcionem.
     */
    protected function addHeadingIds(string $html): string
    {
        return preg_replace_callback(
            '/<h([1-6])([^>]*)>([^<]+)<\/h\1>/i',
            function ($matches) {
                $level = $matches[1];
                $attrs = $matches[2];
                $text = trim(strip_tags($matches[3]));
                $id = Str::slug($text);
                if ($id && ! str_contains($attrs, 'id=')) {
                    $attrs = ' id="'.$id.'"'.$attrs;
                }

                return "<h{$level}{$attrs}>{$matches[3]}</h{$level}>";
            },
            $html
        );
    }
}

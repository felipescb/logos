<?php

test('public approved list page returns success', function () {
    $this->get(route('public.aprovados.economia_criativa_gestao_projetos'))
        ->assertOk();
});

test('public approved list shows a known participant from the dataset', function () {
    $this->get(route('public.aprovados.economia_criativa_gestao_projetos'))
        ->assertOk()
        ->assertSee('Acássio Viríssimo', false)
        ->assertDontSee('kalverissimo@hotmail.com', false);
});

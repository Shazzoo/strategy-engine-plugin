<?php

/*
 * De ?page-parameter komt in de titel en de JSON-LD van het overzicht. Een
 * waarde die geen paginanummer is, mag daar nooit terechtkomen.
 */

test('a page parameter that is not a page number is treated as page 1', function (string $page) {
    $this->receive($this->provenance('scout'));

    $html = $this->renderPage('http://localhost/blog?page='.rawurlencode($page))[0];
    $blog = collect($this->jsonLdNodes($html))->firstWhere('@type', 'Blog');

    expect($html)->not->toContain('</script>test')
        ->and($html)->not->toContain('<b>x</b>')
        ->and($blog['name'])->not->toContain('Pagina')
        ->and($blog['url'])->not->toContain('page=');
})->with([
    'script breakout' => ['1</script>test'],
    'html' => ['2<b>x</b>'],
    'zero' => ['0'],
    'negative' => ['-3'],
]);

test('a real page number still shows in the title and canonical', function () {
    $this->receive($this->provenance('scout'));

    $html = $this->renderPage('http://localhost/blog?page=2')[0];
    $blog = collect($this->jsonLdNodes($html))->firstWhere('@type', 'Blog');

    expect($blog['name'])->toContain('Pagina 2')
        ->and($blog['url'])->toEndWith('?page=2');
});

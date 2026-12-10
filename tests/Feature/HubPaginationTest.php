<?php

use App\Services\SystemsService;

test('hub paginates systems and preserves the selected sort and page size', function () {
    $systems = collect((new SystemsService)->getSystems())
        ->sortByDesc('title')
        ->values();

    $firstPage = $this->get(route('hub', ['per_page' => 3, 'sort' => 'desc']));

    $firstPage->assertOk()
        ->assertSee('Page 1 of 2')
        ->assertSee('Showing 1-3 of '.$systems->count().' systems')
        ->assertSee($systems[0]['title'])
        ->assertSee($systems[1]['title'])
        ->assertSee($systems[2]['title'])
        ->assertDontSee($systems[3]['title'])
        ->assertSee('sort=desc&amp;per_page=3&amp;page=2', false);

    $secondPage = $this->get(route('hub', [
        'per_page' => 3,
        'sort' => 'desc',
        'page' => 2,
    ]));

    $secondPage->assertOk()
        ->assertSee('Page 2 of 2')
        ->assertSee($systems[3]['title'])
        ->assertDontSee($systems[0]['title']);
});

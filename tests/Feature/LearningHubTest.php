<?php

use App\Enums\ChildMemberRole;
use App\Support\LearningHub;

test('visitors can read the Learning Hub and every section without an account', function () {
    $this->get(route('learn.index'))
        ->assertOk()
        ->assertSee('No account needed')
        ->assertSee(route('learn.show', 'family-learning'));

    foreach (LearningHub::slugs() as $slug) {
        $this->get(route('learn.show', $slug))->assertOk()->assertSee(LearningHub::section($slug)['title']);
    }
});

test('every section and every guide can be reached from the hub bar, the chooser and search', function () {
    $hub = $this->get(route('learn.index'))
        ->assertSee('What\'s on your mind?')
        ->assertSee('Words you may hear')
        ->assertSee(route('learn.show', 'child-development').'#act-early');

    foreach (LearningHub::slugs() as $slug) {
        $hub->assertSee('href="'.route('learn.show', $slug).'"', false);
    }

    // Guides shown as tabs keep their own anchor, so search results can open them directly.
    $noticed = $this->get(route('learn.show', 'what-have-you-noticed'))->assertSee('Explore by area');

    foreach (['communication', 'social-interaction', 'play', 'behaviour', 'sensory', 'other'] as $id) {
        $noticed->assertSee('id="'.$id.'"', false);
    }
});

test('unknown sections are not found', function () {
    $this->get('/learn/autism-cure')->assertNotFound();
});

test('every guide names its sources, their dates and its review status', function () {
    $this->get(route('learn.show', 'autism-101'))
        ->assertSee('World Health Organization (WHO)')
        ->assertSee('href="https://www.who.int/news-room/fact-sheets/detail/autism-spectrum-disorders"', false)
        ->assertSee('Published 17 Sep 2025')
        ->assertSee('Sources checked 25 Nov 2026')
        ->assertSee('Professional review: not yet reviewed.');

    $this->get(route('learn.show', 'what-happens-next'))
        ->assertSee('Jabatan Kebajikan Masyarakat (JKM)')
        ->assertSee('Updated 20 May 2025');
});

test('the old About the screening page now opens the Understanding screening section', function () {
    $this->get('/about-screening')->assertRedirect(route('learn.show', 'understanding-screening'))->assertStatus(301);

    $this->get(route('learn.show', 'understanding-screening'))
        ->assertSee('The M-CHAT-R/F Follow-Up interview is required.')
        ->assertSee('Refer immediately for diagnostic evaluation')
        ->assertSee('AQ-Child score bands')
        ->assertSee('A result below the cut-off or in the low band does not rule out autism.');
});

test('the private feature links ask visitors to register and take members to the feature their role allows', function () {
    $this->get(route('learn.show', 'understanding-screening'))
        ->assertSee(route('register'))
        ->assertSee('This needs a free account');

    [$parent, $child] = parentWithChild();
    $this->actingAs($parent)->get(route('learn.show', 'understanding-screening'))
        ->assertSee(route('screening.create'))
        ->assertDontSee('This needs a free account');

    $educator = observerOf($child, ChildMemberRole::Educator);
    $this->actingAs($educator)->get(route('learn.show', 'what-have-you-noticed'))->assertSee(route('observations.create'));
    $this->actingAs($educator)->get(route('learn.show', 'understanding-screening'))->assertDontSee(route('screening.create'));
});

test('child-specific features still need an account', function () {
    $this->get(route('screening.create'))->assertRedirect(route('login'));
    $this->get(route('observations.create'))->assertRedirect(route('login'));
    $this->get(route('support.index'))->assertRedirect(route('login'));
});

test('the Learning Hub is offered in Bahasa Malaysia', function () {
    $this->withCookie('locale', 'ms')->get(route('learn.show', 'autism-101'))
        ->assertSee('<html lang="ms"', false)
        ->assertSee('Apakah autisme?')
        ->assertSee('Salah faham yang biasa');
});

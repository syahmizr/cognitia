<?php

use App\Support\Scenes;

test('a scene with an illustration file shows the image with its description', function () {
    $this->blade('<x-scene name="family-welcome" />')
        ->assertSee('images/illustrations/family-walk.png', false)
        ->assertSee('alt="Two parents out for a walk with their baby in a pram"', false)
        ->assertSee('loading="lazy"', false);

    $this->blade('<x-scene name="family-welcome" decorative eager />')
        ->assertSee('alt=""', false)
        ->assertDontSee('loading="lazy"', false);
});

test('a scene without an illustration file is drawn from the pastel illustrations', function () {
    $this->blade('<x-scene name="grandparents" />')
        ->assertSee('role="img" aria-label="A grandparent spending time with a grandchild"', false)
        ->assertDontSee('<img', false);
});

test('every illustration file a scene points to exists', function () {
    foreach (Scenes::all() as $key => $scene) {
        if (isset($scene['image'])) {
            expect(public_path(Scenes::FOLDER.'/'.$scene['image'][0]))->toBeFile("Missing illustration for scene {$key}");
        }
    }
});

test('an unknown scene renders nothing', function () {
    $this->blade('<x-scene name="not-a-scene" />')->assertDontSee('<figure', false);
});

test('pages credit Storyset for the illustrations', function () {
    $this->get(route('learn.index'))->assertOk()->assertSee('Illustrations by')->assertSee('https://storyset.com/', false);
});

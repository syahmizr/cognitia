<?php

namespace App\Support;

/**
 * Illustrated scenes used in empty states, welcomes and section headers.
 *
 * A scene with an `image` shows that Storyset illustration (public/images/illustrations, free
 * licence, credited in the footer as Storyset requires). A scene without one is drawn from
 * Cognitia's own pastel illustrations on a soft organic shape. Every image in use is recorded in
 * docs/asset-register.md.
 *
 * @phpstan-type Scene array{alt: string, art: list<string>, tint: string, image?: array{0: string, 1: int, 2: int}}
 */
final class Scenes
{
    /**
     * The folder under public/ that holds the illustration files.
     */
    public const FOLDER = 'images/illustrations';

    /**
     * Where the illustrations come from, for the credit Storyset's free licence requires.
     */
    public const CREDIT_URL = 'https://storyset.com/';

    /**
     * Every scene, with its alternative text, the pastel illustrations of its fallback, its tint,
     * and the illustration file (name, width, height) when there is one.
     *
     * @return array<string, Scene>
     */
    public static function all(): array
    {
        return [
            'family-welcome' => ['alt' => __('Two parents out for a walk with their baby in a pram'), 'art' => ['home', 'heart', 'smile'], 'tint' => 'bg-home-soft', 'image' => ['family-walk.png', 900, 693]],
            'playing-together' => ['alt' => __('A toddler playing with a toy car, stacking rings and blocks'), 'art' => ['blocks', 'balloon', 'smile'], 'tint' => 'bg-obs-soft', 'image' => ['toddler-toys.png', 900, 696]],
            'toddler-blocks' => ['alt' => __('A young child sitting with letter blocks'), 'art' => ['blocks', 'sparkles', 'smile'], 'tint' => 'bg-signal-soft', 'image' => ['toddler-blocks.png', 900, 761]],
            'toddler-crawling' => ['alt' => __('A baby crawling towards a teddy bear'), 'art' => ['baby', 'heart'], 'tint' => 'bg-child-soft', 'image' => ['toddler-crawling.png', 900, 711]],
            'parent-calm' => ['alt' => __('A parent gently holding a baby'), 'art' => ['heart', 'sprout'], 'tint' => 'bg-signal-soft', 'image' => ['parent-calm.png', 900, 867]],
            'teddy' => ['alt' => __('A teddy bear'), 'art' => ['heart', 'smile'], 'tint' => 'bg-child-soft', 'image' => ['teddy.png', 900, 766]],
            'sleeping-baby' => ['alt' => __('A baby asleep on a crescent moon'), 'art' => ['sparkles', 'heart'], 'tint' => 'bg-obs-soft', 'image' => ['sleeping-baby.png', 885, 900]],
            'grandparents' => ['alt' => __('A grandparent spending time with a grandchild'), 'art' => ['heart', 'users', 'sprout'], 'tint' => 'bg-child-soft'],
            'teacher-group' => ['alt' => __('A teacher with a small group of children'), 'art' => ['graduation-cap', 'blocks', 'users'], 'tint' => 'bg-screen-soft'],
            'talking-with-doctor' => ['alt' => __('A parent talking with a health professional'), 'art' => ['message-circle-more', 'clipboard-check', 'heart'], 'tint' => 'bg-sky-soft'],
            'friends-together' => ['alt' => __('Children and family members sharing a happy moment'), 'art' => ['users', 'balloon', 'sparkles'], 'tint' => 'bg-obs-soft'],
            'writing-notes' => ['alt' => __('An adult writing a note while a child plays nearby'), 'art' => ['file-text', 'lightbulb', 'smile'], 'tint' => 'bg-home-soft'],
        ];
    }

    /**
     * One scene, or null when the key is unknown.
     *
     * @return Scene|null
     */
    public static function find(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }
}

<?php

namespace App\Models\Concerns;

/**
 * Library content is written in English and Bahasa Melayu and stored as {"en": …, "ms": …}.
 * The interface language is shown when it has text, English otherwise.
 */
trait HasLocalizedText
{
    /**
     * Get one text attribute in the current language.
     */
    public function localized(string $attribute): string
    {
        /** @var array<string, string>|null $values */
        $values = $this->getAttribute($attribute);

        if (! is_array($values)) {
            return '';
        }

        return ($values[app()->getLocale()] ?? '') !== '' ? $values[app()->getLocale()] : ($values['en'] ?? '');
    }

    /**
     * Get one list attribute (such as steps or materials) in the current language.
     *
     * @return list<string>
     */
    public function localizedList(string $attribute): array
    {
        /** @var array<string, list<string>>|null $values */
        $values = $this->getAttribute($attribute);

        if (! is_array($values)) {
            return [];
        }

        $list = $values[app()->getLocale()] ?? [];

        return $list !== [] ? $list : ($values['en'] ?? []);
    }
}

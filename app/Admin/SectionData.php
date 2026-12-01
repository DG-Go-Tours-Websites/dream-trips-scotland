<?php

namespace App\Admin;

/**
 * Applies a submitted section form to the stored wording. The stored value decides the
 * shape and types, so a form post can change content but not the structure of a section.
 */
class SectionData
{
    /** Settings that decide how a section works; shown but never changed from the form. */
    public const LOCKED = ['type', 'shared', 'context', 'variant', 'panel', 'layout', 'members_of', 'tour_type', 'destination', 'image_side', 'tone', 'featured', 'size'];

    public static function apply(mixed $stored, mixed $submitted, string $key = ''): mixed
    {
        if (is_array($stored)) {
            if (array_is_list($stored)) {
                if (! $stored) {
                    return $stored;
                }
                $template = $stored[0];

                // Entries may have been added, removed or reordered: take the submitted order.
                return array_values(array_map(
                    fn ($entry, $index) => self::apply($stored[$index] ?? $template, $entry, $key),
                    is_array($submitted) ? $submitted : [],
                    is_array($submitted) ? array_keys($submitted) : [],
                ));
            }

            $result = [];
            foreach ($stored as $name => $value) {
                $result[$name] = ! in_array($name, self::LOCKED, true) && is_array($submitted) && array_key_exists($name, $submitted)
                    ? self::apply($value, $submitted[$name], (string) $name)
                    : $value;
            }

            return $result;
        }

        if (self::isImage($key)) {
            return is_numeric($submitted) ? (int) $submitted : null;
        }

        return match (true) {
            is_bool($stored) => (bool) $submitted,
            is_int($stored) => is_numeric($submitted) ? (int) $submitted : $stored,
            default => is_scalar($submitted) ? strip_tags((string) $submitted) : '',
        };
    }

    public static function isImage(string $key): bool
    {
        return $key === 'image';
    }
}

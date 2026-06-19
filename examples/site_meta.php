<?php

/**
 * Site meta information container
 * 
 * Provides a structured way to store and retrieve site metadata,
 * including a method to generate a concise description text.
 */

class SiteMeta
{
    private array $items = [];

    /**
     * Add a new meta item
     */
    public function add(string $key, string $value): void
    {
        $this->items[$key] = $value;
    }

    /**
     * Get a meta value by key
     */
    public function get(string $key): ?string
    {
        return $this->items[$key] ?? null;
    }

    /**
     * Get all meta items as associative array
     */
    public function all(): array
    {
        return $this->items;
    }

    /**
     * Generate a short description string from selected keys.
     *
     * @param array $keys Keys to include in the description
     * @return string
     */
    public function generateDescription(array $keys = []): string
    {
        $parts = [];
        foreach ($keys as $key) {
            if (isset($this->items[$key])) {
                $parts[] = $this->items[$key];
            }
        }
        return implode(' - ', $parts);
    }

    /**
     * Magic method to echo the object as a description
     */
    public function __toString(): string
    {
        return $this->generateDescription(['site_name', 'brand', 'url']);
    }
}

// --- Example usage ---

$meta = new SiteMeta();

// Populate with sample data
$meta->add('site_name', 'PC International');
$meta->add('brand', '华体会');
$meta->add('url', 'https://pc-intl-hth.com');
$meta->add('language', 'zh-CN');
$meta->add('tagline', 'Your trusted platform');

// Generate a short description
$description = $meta->generateDescription(['brand', 'site_name', 'url']);

// Output safely (HTML escaped)
echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
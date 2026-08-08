
<?php
/**
 * Automated SEO Slug Generator Helper (Sample Snippet)
 * Focus: Character Normalization, Accent Removal, and Permalink Cleaning
 */

declare(strict_types=1);

/**
 * Generates an SEO-friendly URL slug from a article title.
 * 
 * @param string $title Raw news headline
 * @return string Sanitized URL slug
 */
function createNewsSlug(string $title): string 
{
    // Convert to lower case and trim surrounding whitespace
    $slug = mb_strtolower(trim($title), 'UTF-8');

    // Replace accented characters
    $accentMap = [
        'á'=>'a', 'é'=>'e', 'í'=>'i', 'ó'=>'o', 'ú'=>'u', 'ñ'=>'n',
        'ä'=>'a', 'ë'=>'e', 'ï'=>'i', 'ö'=>'o', 'ü'=>'u', 'à'=>'a', 'è'=>'e'
    ];
    $slug = strtr($slug, $accentMap);

    // Replace non-alphanumeric characters with hyphens
    $slug = preg_replace('/[^a-z0-9]/', '-', $slug);

    // Reduce multiple consecutive hyphens into a single hyphen
    $slug = preg_replace('/-+/', '-', $slug);

    // Strip leading and trailing hyphens
    return trim($slug, '-');
}
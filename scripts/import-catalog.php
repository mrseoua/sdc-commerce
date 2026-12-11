<?php
/**
 * Staging-only, create-only WooCommerce catalog importer for WP-CLI.
 * Usage: wp eval-file /absolute/path/scripts/import-catalog.php /absolute/path/catalog.json
 */
if (!defined('WP_CLI') || !WP_CLI) {
    exit;
}
$base = '/home/fv630979/sdc-dev.mrseo.com.ua';
if (realpath(ABSPATH) !== $base . '/www'
    || rtrim((string) get_option('home'), '/') !== 'https://www.sdc-dev.mrseo.com.ua'
    || rtrim((string) get_option('siteurl'), '/') !== 'https://www.sdc-dev.mrseo.com.ua'
    || !class_exists('WC_Product_Simple') || !taxonomy_exists('product_cat')) {
    WP_CLI::error('Refusing: expected SDC staging WordPress with WooCommerce.');
}
$file = $args[0] ?? '';
if (!is_string($file) || !is_file($file) || filesize($file) > 262144
    || !str_starts_with((string) realpath($file), $base . '/repository/catalog/')) {
    WP_CLI::error('Expected a JSON manifest in the staging repository catalog directory.');
}
$lock = fopen($base . '/catalog-import.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
    WP_CLI::error('Catalog import already running or lock unavailable.');
}
try {
    $data = json_decode(file_get_contents($file), true, 32, JSON_THROW_ON_ERROR);
    if (!is_array($data) || !isset($data['categories'], $data['products'])
        || !is_array($data['categories']) || !array_is_list($data['categories'])
        || !is_array($data['products']) || !array_is_list($data['products'])
        || count($data['categories']) > 100 || count($data['products']) > 100) {
        throw new RuntimeException('Invalid manifest: categories/products lists, maximum 100 each.');
    }
    $slug_ok = static fn($v) => is_string($v) && preg_match('/^[a-z0-9][a-z0-9-]{0,79}$/D', $v);
    $name_ok = static fn($v) => is_string($v) && trim($v) !== '' && strlen($v) <= 240 && sanitize_text_field($v) === $v;
    $seen = [];
    $skus = [];
    foreach ($data['categories'] as $c) {
        if (!is_array($c) || !$slug_ok($c['slug'] ?? null) || !$name_ok($c['name'] ?? null)
            || isset($seen[$c['slug']])) {
            throw new RuntimeException('Invalid or duplicate category.');
        }
        $parent = $c['parent'] ?? '';
        if ($parent !== '' && (!$slug_ok($parent) || !isset($seen[$parent]))) {
            throw new RuntimeException('Parent must precede child in manifest.');
        }
        $seen[$c['slug']] = true;
    }
    foreach ($data['products'] as $p) {
        if (!is_array($p) || !$name_ok($p['name'] ?? null) || !is_string($p['sku'] ?? null)
            || !preg_match('/^[A-Za-z0-9][A-Za-z0-9_.-]{0,79}$/D', $p['sku'])
            || isset($skus[strtolower($p['sku'])])
            || !isset($p['categories']) || !is_array($p['categories']) || !array_is_list($p['categories'])
            || count($p['categories']) < 1 || count($p['categories']) > 20) {
            throw new RuntimeException('Invalid or duplicate product.');
        }
        $skus[strtolower($p['sku'])] = true;
        foreach ($p['categories'] as $slug) {
            if (!$slug_ok($slug) || !isset($seen[$slug])) {
                throw new RuntimeException('Unknown product category.');
            }
        }
    }
    // Check existing categories before writing; never move or rename one.
    $ids = [];
    foreach ($data['categories'] as $c) {
        $parent = $c['parent'] ?? '';
        $term = get_term_by('slug', $c['slug'], 'product_cat');
        if ($term) {
            $expected = $parent === '' ? 0 : ($ids[$parent] ?? -1);
            if ($term->name !== $c['name'] || (int) $term->parent !== $expected) {
                throw new RuntimeException('Existing category conflict: ' . $c['slug']);
            }
            $ids[$c['slug']] = (int) $term->term_id;
        }
    }
    foreach ($data['categories'] as $c) {
        $slug = $c['slug'];
        if (isset($ids[$slug])) {
            WP_CLI::log('CATEGORY EXISTS: ' . $slug . ' #' . $ids[$slug]);
            continue;
        }
        $parent = $c['parent'] ?? '';
        $result = wp_insert_term($c['name'], 'product_cat', [
            'slug' => $slug,
            'parent' => $parent === '' ? 0 : $ids[$parent],
        ]);
        if (is_wp_error($result)) {
            throw new RuntimeException('Category creation failed: ' . $slug . ': ' . $result->get_error_message());
        }
        $ids[$slug] = (int) $result['term_id'];
        $actual = get_term($ids[$slug], 'product_cat');
        if (is_wp_error($actual) || !$actual || $actual->slug !== $slug) {
            throw new RuntimeException('Category slug conflict: ' . $slug);
        }
        WP_CLI::log('CATEGORY CREATED: ' . $slug . ' #' . $ids[$slug]);
    }
    foreach ($data['products'] as $p) {
        $existing = wc_get_product_id_by_sku($p['sku']);
        if ($existing) {
            WP_CLI::log('PRODUCT EXISTS, NOT MODIFIED: ' . $p['sku'] . ' #' . $existing);
            continue;
        }
        $product = new WC_Product_Simple();
        $product->set_name($p['name']);
        $product->set_sku($p['sku']);
        $product->set_status('draft');
        $product->set_category_ids(array_values(array_unique(array_map(static fn($slug) => $ids[$slug], $p['categories']))));
        $id = $product->save();
        if (!$id) {
            throw new RuntimeException('Product save failed: ' . $p['sku']);
        }
        WP_CLI::log('PRODUCT DRAFT CREATED: ' . $p['sku'] . ' #' . $id);
    }
    WP_CLI::success('Catalog import complete.');
} catch (Throwable $e) {
    WP_CLI::error('Import stopped; earlier writes may remain: ' . $e->getMessage());
}

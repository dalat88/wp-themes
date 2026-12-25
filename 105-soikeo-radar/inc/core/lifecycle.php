<?php
defined('ABSPATH') || exit;

const SKRA_OWNER_META = '_theme_owner';
const SKRA_PARKED_META = '_theme_parked_slug';
const SKRA_SUM_META = '_theme_sum';

function skra_is_active(): bool
{
    $all = wp_load_alloptions();
    return (string) ($all['stylesheet'] ?? get_option('stylesheet')) === SKRA_STORE;
}

function skra_own_post(int $id): void
{
    if ($id > 0) {
        update_post_meta($id, SKRA_OWNER_META, SKRA_STORE);
    }
}

function skra_post_owner(int $id): string
{
    $owner = (string) get_post_meta($id, SKRA_OWNER_META, true);
    if ($owner !== '') {
        return $owner;
    }
    foreach (array_keys((array) get_post_meta($id)) as $key) {
        if (preg_match(SKRA_LEGACY_META, (string) $key, $m)) {
            return $m[1] === 'skra' ? SKRA_STORE : (SKRA_SITE['owners'][$m[1]] ?? 'legacy:' . $m[1]);
        }
    }
    return '';
}

const SKRA_LEGACY_META = '/^_([a-z0-9]+)_(?:page_sum|seed|section|key|h1_default|url_bucket|cover_title|cover_label|cover_league|auto)$/';

function skra_stamp_legacy(): void
{
    global $wpdb;
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT DISTINCT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id = p.ID
         LEFT JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s
         WHERE p.post_type IN ('page', 'post') AND p.post_status NOT IN ('trash', 'auto-draft', 'inherit') AND o.meta_id IS NULL
           AND m.meta_key REGEXP %s",
        SKRA_OWNER_META,
        '^_[a-z0-9]+_(page_sum|seed|section|key|h1_default|url_bucket|cover_title|cover_label|cover_league|auto)$'
    ));
    foreach (array_map('intval', $ids) as $id) {
        $owner = skra_post_owner($id);
        if ($owner !== '') {
            update_post_meta($id, SKRA_OWNER_META, $owner);
        }
    }
}

function skra_is_foreign(int $id): bool
{
    $owner = skra_post_owner($id);
    return $owner !== '' && $owner !== SKRA_STORE;
}

function skra_post_by_path(string $path, string $type = 'page'): ?WP_Post
{
    $post = $path !== '' ? get_page_by_path($path, OBJECT, $type) : null;
    return $post instanceof WP_Post && $post->post_type === $type ? $post : null;
}

function skra_free_path(string $slug, int $parent): void
{
    global $wpdb;
    $ids = $wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_name = %s AND post_parent = %d", $slug, $parent));
    foreach (array_map('intval', $ids) as $id) {
        $wpdb->update($wpdb->posts, array('post_name' => $slug . '-anh-' . $id), array('ID' => $id));
        clean_post_cache($id);
    }
}

function skra_post_at(string $path, string $type = 'page'): ?WP_Post
{
    $post = skra_post_by_path($path, $type);
    if ($post && skra_is_foreign((int) $post->ID)) {
        skra_park((int) $post->ID);
        $post = skra_post_by_path($path, $type);
    }
    return $post;
}

function skra_parked_type(string $type, string $owner, int $max = 20): string
{
    return substr($type . '~' . $owner, 0, $max);
}

function skra_park(int $id): void
{
    global $wpdb;
    $post = get_post($id);
    $owner = skra_post_owner($id);
    if (!$post || $owner === '' || !in_array($post->post_type, array('page', 'post'), true)) {
        return;
    }
    if (!get_post_meta($id, SKRA_OWNER_META, true)) {
        update_post_meta($id, SKRA_OWNER_META, $owner);
    }
    clean_post_cache($id);
    $wpdb->update($wpdb->posts, skra_parked_before($id) + array('post_type' => skra_parked_type($post->post_type, $owner)), array('ID' => $id));
    clean_post_cache($id);
}

function skra_parked_before(int $id): array
{
    $mark = (string) get_post_meta($id, SKRA_PARKED_META, true);
    if ($mark === '') {
        return array();
    }
    delete_post_meta($id, SKRA_PARKED_META);
    [$status, $slug] = str_contains($mark, ':') ? explode(':', $mark, 2) : array('publish', $mark);
    return array('post_status' => $status, 'post_name' => $slug);
}

function skra_unpark(int $id): bool
{
    global $wpdb;
    $post = get_post($id);
    if (!$post) {
        return false;
    }
    $type = strtok($post->post_type, '~');
    $back = skra_parked_before($id);
    $slug = $back['post_name'] ?? $post->post_name;
    $holder = $slug !== '' && !$post->post_parent ? skra_post_at($slug, $type) : null;
    if ($holder && (int) $holder->ID !== $id && skra_post_owner((int) $holder->ID) === '') {
        return false;
    }
    $wpdb->update($wpdb->posts, $back + array('post_type' => $type), array('ID' => $id));
    clean_post_cache($id);
    if (($back['post_status'] ?? $post->post_status) === 'future' && !wp_next_scheduled('publish_future_post', array($id))) {
        wp_schedule_single_event(max(time(), (int) strtotime($post->post_date_gmt . ' GMT')), 'publish_future_post', array($id));
    }
    return true;
}

add_action('publish_future_post', function ($id) {
    $post = get_post((int) $id);
    if ($post && str_contains($post->post_type, '~')) {
        remove_action('publish_future_post', 'check_and_publish_future_post', 10);
    } elseif (skra_is_active() && skra_is_foreign((int) $id)) {
        skra_park((int) $id);
        remove_action('publish_future_post', 'check_and_publish_future_post', 10);
    } elseif (!has_action('publish_future_post', 'check_and_publish_future_post')) {
        add_action('publish_future_post', 'check_and_publish_future_post', 10);
    }
}, 1);

function skra_owned_ids(bool $mine): array
{
    global $wpdb;
    $sql = "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s
            WHERE p.post_type IN ('page', 'post') AND p.post_status NOT IN ('trash', 'auto-draft', 'inherit') AND o.meta_value " . ($mine ? '= %s' : "NOT IN ('', %s)");
    return array_map('intval', $wpdb->get_col($wpdb->prepare($sql, SKRA_OWNER_META, SKRA_STORE)));
}

function skra_parked_ids(): array
{
    global $wpdb;
    return array_map('intval', $wpdb->get_col($wpdb->prepare(
        "SELECT p.ID FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s AND o.meta_value = %s
         LEFT JOIN {$wpdb->postmeta} k ON k.post_id = p.ID AND k.meta_key = %s
         WHERE p.post_status <> 'trash' AND (p.post_type IN (%s, %s) OR (p.post_type IN ('page', 'post') AND k.meta_id IS NOT NULL)) ORDER BY p.post_parent, p.ID",
        SKRA_OWNER_META,
        SKRA_STORE,
        SKRA_PARKED_META,
        skra_parked_type('page', SKRA_STORE),
        skra_parked_type('post', SKRA_STORE)
    )));
}

function skra_own_menu(string $location = ''): int
{
    $meta = array(array('key' => SKRA_OWNER_META, 'value' => SKRA_STORE));
    if ($location !== '') {
        $meta[] = array('key' => '_theme_menu_location', 'value' => $location);
    }
    $terms = get_terms(array('taxonomy' => 'nav_menu', 'hide_empty' => false, 'fields' => 'ids', 'meta_query' => $meta));
    return is_array($terms) && count($terms) >= 1 ? (int) $terms[0] : 0;
}

function skra_menu_owner(int $menu_id): string
{
    return (string) get_term_meta($menu_id, SKRA_OWNER_META, true);
}

function skra_create_menu(string $name, string $location = ''): int
{
    if (wp_get_nav_menu_object($name)) {
        $name .= ' · ' . SKRA_SITE['brand'];
    }
    $id = wp_create_nav_menu($name);
    if (is_wp_error($id) || !$id) {
        return 0;
    }
    update_term_meta((int) $id, SKRA_OWNER_META, SKRA_STORE);
    if ($location !== '') {
        update_term_meta((int) $id, '_theme_menu_location', $location);
    }
    return (int) $id;
}

add_filter('pre_option_generate_settings', function () {
    $own = get_option('skra_gp_settings', null);
    return is_array($own) ? $own : array();
});
add_filter('pre_update_option_generate_settings', function ($value, $old) {
    update_option('skra_gp_settings', is_array($value) ? $value : array(), false);
    return $old;
}, 10, 2);

add_action('after_setup_theme', function () {
    if (get_option('generate_db_version', false) === false && defined('GENERATE_VERSION')) {
        update_option('generate_db_version', GENERATE_VERSION);
    }
    $own = get_option('skra_gp_settings', array());
    if (is_array($own) && isset($own['combine_css']) && ($own['structure'] ?? '') === 'floats') {
        $old = array('combine_css', 'structure', 'icons', 'container_width', 'container_alignment', 'nav_position_setting');
        update_option('skra_gp_settings', array_diff_key($own, array_flip($old)), false);
        delete_option('generate_dynamic_css_output');
        delete_option('generate_dynamic_css_cached_version');
    }
}, 20);

const SKRA_OWN_TAXONOMIES = array('category', 'post_tag', 'nav_menu');

function skra_terms_claim(): void
{
    global $wpdb;
    $ids = $wpdb->get_col($wpdb->prepare(
        "SELECT tt.term_id FROM {$wpdb->term_taxonomy} tt LEFT JOIN {$wpdb->termmeta} t ON t.term_id = tt.term_id AND t.meta_key = %s
         JOIN {$wpdb->term_relationships} r ON r.term_taxonomy_id = tt.term_taxonomy_id
         JOIN {$wpdb->posts} p ON p.ID = r.object_id AND p.post_type NOT IN ('revision', 'nav_menu_item') AND p.post_status <> 'auto-draft'
         LEFT JOIN {$wpdb->postmeta} o ON o.post_id = p.ID AND o.meta_key = %s
         WHERE tt.taxonomy IN ('category', 'post_tag') AND t.meta_id IS NULL AND tt.term_id <> %d
         GROUP BY tt.term_id HAVING SUM(CASE WHEN o.meta_value = %s THEN 0 ELSE 1 END) = 0",
        SKRA_OWNER_META,
        SKRA_OWNER_META,
        (int) get_option('default_category'),
        SKRA_STORE
    ));
    foreach ($ids as $id) {
        update_term_meta((int) $id, SKRA_OWNER_META, SKRA_STORE);
    }
}

function skra_terms_park(bool $mine): void
{
    global $wpdb;
    skra_default_category_free($mine);
    $rows = $wpdb->get_results($wpdb->prepare(
        "SELECT tt.term_taxonomy_id id, tt.term_id term, tt.taxonomy tax, o.meta_value owner FROM {$wpdb->term_taxonomy} tt
         JOIN {$wpdb->termmeta} o ON o.term_id = tt.term_id AND o.meta_key = %s
         WHERE tt.taxonomy IN ('category', 'post_tag', 'nav_menu') AND o.meta_value " . ($mine ? '= %s' : "NOT IN ('', %s)"),
        SKRA_OWNER_META,
        SKRA_STORE
    ));
    foreach ($rows as $row) {
        $wpdb->update($wpdb->term_taxonomy, array('taxonomy' => skra_parked_type($row->tax, $row->owner, 32)), array('term_taxonomy_id' => $row->id));
        clean_term_cache(array((int) $row->term), $row->tax);
    }
}

function skra_default_category_free(bool $mine): void
{
    $owner = (string) get_term_meta((int) get_option('default_category'), SKRA_OWNER_META, true);
    if ($owner === '' || ($owner === SKRA_STORE) !== $mine) {
        return;
    }
    foreach (get_terms(array('taxonomy' => 'category', 'hide_empty' => false, 'orderby' => 'term_id')) as $term) {
        if ((string) get_term_meta($term->term_id, SKRA_OWNER_META, true) === '') {
            update_option('default_category', $term->term_id);
            return;
        }
    }
    $made = wp_insert_term('Chưa phân loại', 'category', array('slug' => 'chua-phan-loai'));
    if (!is_wp_error($made)) {
        update_option('default_category', (int) $made['term_id']);
    }
}

function skra_terms_unpark(): void
{
    global $wpdb;
    foreach (SKRA_OWN_TAXONOMIES as $tax) {
        $rows = $wpdb->get_results($wpdb->prepare(
            "SELECT tt.term_taxonomy_id id, tt.term_id term, t.slug FROM {$wpdb->term_taxonomy} tt JOIN {$wpdb->terms} t ON t.term_id = tt.term_id WHERE tt.taxonomy = %s",
            skra_parked_type($tax, SKRA_STORE, 32)
        ));
        foreach ($rows as $row) {
            $taken = get_term_by('slug', $row->slug, $tax);
            if ($taken && $tax !== 'nav_menu') {
                $wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->term_relationships} (object_id, term_taxonomy_id, term_order) SELECT object_id, %d, 0 FROM {$wpdb->term_relationships} WHERE term_taxonomy_id = %d", $taken->term_taxonomy_id, $row->id));
                continue;
            }
            $wpdb->update($wpdb->term_taxonomy, array('taxonomy' => $tax), array('term_taxonomy_id' => $row->id));
            clean_term_cache(array((int) $row->term), $tax);
        }
    }
}

function skra_terms_settle(): void
{
    global $wpdb;
    $ids = $wpdb->get_col(
        "SELECT p.ID FROM {$wpdb->posts} p WHERE p.post_type = 'post' AND p.post_status NOT IN ('trash', 'auto-draft', 'inherit')
         AND NOT EXISTS (SELECT 1 FROM {$wpdb->term_relationships} r JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = r.term_taxonomy_id AND tt.taxonomy = 'category' WHERE r.object_id = p.ID)"
    );
    foreach ($ids as $id) {
        wp_set_object_terms((int) $id, array((int) get_option('default_category')), 'category', true);
    }
    foreach (array('category', 'post_tag') as $tax) {
        $all = $wpdb->get_col($wpdb->prepare("SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy} WHERE taxonomy = %s", $tax));
        if ($all) {
            wp_update_term_count_now(array_map('intval', $all), $tax);
        }
        clean_taxonomy_cache($tax);
    }
}

add_filter('wp_get_nav_menu_items', fn ($items) => is_admin() ? $items : array_values(array_filter((array) $items, function ($item) {
    return match ($item->type ?? '') {
        'post_type' => !str_contains((string) get_post_type((int) $item->object_id), '~'),
        'taxonomy' => get_term((int) $item->object_id, $item->object) instanceof WP_Term,
        default => true,
    };
})), 5);

function skra_parked_summary(): array
{
    global $wpdb;
    $out = array();
    foreach ($wpdb->get_results("SELECT SUBSTRING_INDEX(post_type, '~', -1) owner, COUNT(*) n FROM {$wpdb->posts} WHERE post_type LIKE 'page~%' OR post_type LIKE 'post~%' GROUP BY 1") as $row) {
        $out[$row->owner] = array((int) $row->n, 0);
    }
    foreach ($wpdb->get_results("SELECT SUBSTRING_INDEX(taxonomy, '~', -1) owner, COUNT(*) n FROM {$wpdb->term_taxonomy} WHERE taxonomy LIKE '%~%' GROUP BY 1") as $row) {
        $out[$row->owner] = array($out[$row->owner][0] ?? 0, (int) $row->n);
    }
    unset($out[SKRA_STORE]);
    ksort($out);
    return $out;
}

function skra_parked_delete(string $owner): int
{
    global $wpdb;
    if ($owner === '' || $owner === SKRA_STORE) {
        return 0;
    }
    $n = 0;
    $types = array(skra_parked_type('page', $owner), skra_parked_type('post', $owner));
    foreach ($wpdb->get_col($wpdb->prepare("SELECT ID FROM {$wpdb->posts} WHERE post_type IN (%s, %s)", $types)) as $id) {
        $n += wp_delete_post((int) $id, true) ? 1 : 0;
    }
    foreach (SKRA_OWN_TAXONOMIES as $tax) {
        foreach ($wpdb->get_results($wpdb->prepare("SELECT term_taxonomy_id id, term_id term FROM {$wpdb->term_taxonomy} WHERE taxonomy = %s", skra_parked_type($tax, $owner, 32))) as $row) {
            if ($tax === 'nav_menu') {
                foreach ($wpdb->get_col($wpdb->prepare("SELECT object_id FROM {$wpdb->term_relationships} WHERE term_taxonomy_id = %d", $row->id)) as $item) {
                    wp_delete_post((int) $item, true);
                }
            }
            $wpdb->delete($wpdb->term_relationships, array('term_taxonomy_id' => $row->id));
            $wpdb->delete($wpdb->term_taxonomy, array('term_taxonomy_id' => $row->id));
            $wpdb->delete($wpdb->termmeta, array('term_id' => $row->term));
            $wpdb->delete($wpdb->terms, array('term_id' => $row->term));
            $n++;
        }
    }
    return $n;
}

add_action('init', function () {
    if (!get_option('theme_switched')) {
        return;
    }
    global $wpdb;
    $free = (string) $wpdb->get_var($wpdb->prepare('SELECT GET_LOCK(%s, 0)', 'theme_switch_' . md5(DB_NAME . $wpdb->prefix))) === '1';
    if (!$free || !$wpdb->get_var("SELECT option_value FROM {$wpdb->options} WHERE option_name = 'theme_switched'")) {
        remove_action('init', 'check_theme_switched', 99);
    }
}, 98);

add_action('after_switch_theme', function () {
    $GLOBALS['skra_widgets_saved'] = is_array(get_theme_mod('sidebars_widgets'));
}, 1);

add_action('after_switch_theme', function () {
    add_action('shutdown', fn () => update_option('rewrite_rules', ''));
}, 99);

add_action('after_switch_theme', 'skra_activate', 11);

function skra_own_sidebars(): array
{
    $gp = array('sidebar-1', 'sidebar-2', 'header', 'top-bar', 'footer-bar', 'footer-1', 'footer-2', 'footer-3', 'footer-4', 'footer-5');
    $own = array_diff(array_keys((array) ($GLOBALS['wp_registered_sidebars'] ?? array())), $gp);
    return array_values(array_unique((array) apply_filters('skra_own_sidebars', $own)));
}

function skra_widgets_arrive(): void
{
    $copy = get_option('skra_widgets');
    $own = skra_own_sidebars();
    $known = (array) ($GLOBALS['wp_registered_widgets'] ?? array());
    $now = wp_get_sidebars_widgets();
    $all = array();
    $next = array();
    foreach ($now as $id => $widgets) {
        $widgets = is_array($widgets) ? $widgets : array();
        $all = array_merge($all, $widgets);
        if ($id !== 'wp_inactive_widgets') {
            $next[$id] = in_array($id, $own, true) && !empty($GLOBALS['skra_widgets_saved']) ? $widgets : array();
        }
    }
    foreach (is_array($copy) ? $own : array() as $id) {
        $next[$id] = array_values(array_filter((array) ($copy[$id] ?? array()), fn ($widget) => isset($known[$widget])));
    }
    $next['wp_inactive_widgets'] = array_values(array_diff(array_unique($all), array_merge(array(), ...array_values($next))));
    wp_set_sidebars_widgets($next);
    update_option('skra_widgets_live', 1, false);
}

function skra_widgets_leave(): void
{
    $own = skra_own_sidebars();
    if ($own && get_option('skra_widgets_live')) {
        update_option('skra_widgets', array_intersect_key((array) get_option('sidebars_widgets', array()), array_flip($own)), false);
    }
    delete_option('skra_widgets_live');
}

function skra_park_others(): void
{
    skra_stamp_legacy();
    foreach (skra_owned_ids(false) as $id) {
        skra_park($id);
    }
    skra_terms_park(false);
    update_option('skra_parking', '2', false);
}

function skra_activate(): void
{
    skra_park_others();
    skra_terms_unpark();
    foreach (skra_parked_ids() as $id) {
        skra_unpark($id);
    }
    $locations = (array) get_theme_mod('nav_menu_locations', array());
    $kept = array_filter($locations, function ($menu_id, $location) {
        $owner = skra_menu_owner((int) $menu_id);
        return $owner === '' ? (bool) wp_get_nav_menu_object((int) $menu_id) : $owner === SKRA_STORE && get_term_meta((int) $menu_id, '_theme_menu_location', true) === $location;
    }, ARRAY_FILTER_USE_BOTH);
    if ($kept !== $locations) {
        set_theme_mod('nav_menu_locations', $kept);
    }
    skra_widgets_arrive();
}
add_action('after_switch_theme', 'skra_terms_settle', 14);

add_action('init', function () {
    if (skra_is_active() && !get_option('theme_switched') && get_option('skra_parking') !== '2') {
        skra_park_others();
        skra_terms_settle();
    }
}, 29);

add_action('switch_theme', 'skra_deactivate');

function skra_deactivate(): void
{
    skra_widgets_leave();
    skra_stamp_legacy();
    skra_terms_claim();
    foreach (array('page_on_front', 'page_for_posts', 'wp_page_for_privacy_policy') as $key) {
        if (skra_post_owner((int) get_option($key)) === SKRA_STORE) {
            update_option($key, 0);
        }
    }
    if (!get_option('page_on_front')) {
        update_option('show_on_front', 'posts');
    }
    foreach (skra_owned_ids(true) as $id) {
        skra_park($id);
    }
    skra_terms_park(true);
    skra_terms_settle();
    foreach ((array) _get_cron_array() as $events) {
        foreach (array_keys((array) $events) as $hook) {
            if (preg_match('/^(?:skra|skrac)_/', (string) $hook) || in_array(true, array_map(fn ($p) => str_starts_with((string) $hook, $p), (array) apply_filters('skra_cron_prefixes', array())), true)) {
                wp_unschedule_hook($hook);
            }
        }
    }
    delete_option('skra_content_lock');
    update_option('skra_work', 0, true);
}

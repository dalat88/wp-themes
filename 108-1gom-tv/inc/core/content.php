<?php
defined('ABSPATH') || exit;

const GOTV_CONTENT_DIR = __DIR__ . '/../../content/';

remove_filter('pre_term_description', 'wp_filter_kses');
add_filter('pre_term_description', 'wp_filter_post_kses');
add_action('after_switch_theme', fn () => gotv_content_sync('activate'), 12);
add_action('init', function () {
    if (gotv_is_active() && !wp_installing() && !get_option('theme_switched') && (gotv_content_state()['hash'] ?? '') !== GOTV_SITE['content']) {
        gotv_content_sync('update');
    }
}, 30);

function gotv_content_state(): array
{
    $state = get_option('gotv_content');
    return is_array($state) ? $state : array();
}

function gotv_content_sync(string $mode = 'update'): ?array
{
    if (!gotv_is_active() || wp_installing()) {
        return null;
    }
    $lock = (int) get_option('gotv_content_lock', 0);
    if ($lock > time() - 300 || ($lock && !delete_option('gotv_content_lock')) || !add_option('gotv_content_lock', time(), '', false)) {
        return null;
    }
    $author = gotv_first_admin();
    if (!$author) {
        delete_option('gotv_content_lock');
        return null;
    }
    if (function_exists('set_time_limit')) {
        @set_time_limit(300);
    }
    $data = gotv_content_files();
    $state = gotv_content_state();
    $first = !$state;
    if ($first) {
        $state = apply_filters('gotv_content_state_init', array(
            'pages' => array_map('intval', (array) get_option('gotv_pages_done', array())),
            'posts' => array_map('intval', (array) get_option('gotv_posts_done', array())),
        ));
    }
    $state += array('pages' => array(), 'posts' => array(), 'cats' => array(), 'menus' => array());
    $log = array();
    $kses = has_filter('content_save_pre', 'wp_filter_post_kses') !== false;
    if ($kses) {
        kses_remove_filters();
    }

    gotv_content_settings($data['site'], $first || $mode === 'activate', $log);
    foreach ($data['categories'] as $slug => $cat) {
        $state['cats'][$slug] = gotv_content_category($slug, $cat, $first || $mode === 'activate', $log);
    }
    foreach (array_diff_key($state['pages'], $data['pages']) as $slug => $id) {
        if (!is_string($slug)) {
            continue;
        }
        if ($id && get_post_status($id) === 'publish' && get_post_meta($id, GOTV_OWNER_META, true) === GOTV_STORE) {
            wp_update_post(array('ID' => $id, 'post_status' => 'draft'));
            $log['retired'][] = $slug;
        }
        unset($state['pages'][$slug]);
    }
    foreach ($data['pages'] as $slug => $page) {
        $state['pages'][$slug] = gotv_content_post('page', $slug, $page, $state, $mode, $author, $log);
    }
    $state['posts'] = array();
    $state['menus'] = array();
    foreach ($data['menus'] as $place => $menu) {
        $state['menus'][$place] = gotv_content_menu(gotv_menu_location($place), $menu, $state, $mode, $log);
    }
    gotv_content_menus_retire($state['menus']);
    gotv_content_reading($data['site'], $state, $first || $mode === 'activate', $log);

    if ($kses) {
        kses_init_filters();
    }
    $state['hash'] = GOTV_SITE['content'];
    $state['at'] = time();
    $state['log'] = $log;
    update_option('gotv_content', $state, true);
    delete_option('gotv_content_lock');
    do_action('gotv_content_imported', $state, $mode);
    if (array_intersect_key($log, array('created' => 1, 'permalink' => 1))) {
        delete_option('rewrite_rules');
    }
    return $log;
}

function gotv_first_admin(): int
{
    $admins = get_users(array('role' => 'administrator', 'orderby' => 'ID', 'order' => 'ASC', 'number' => 1, 'fields' => 'ID'));
    return (int) ($admins[0] ?? 0);
}

function gotv_content_json(string $name): array
{
    $v = json_decode((string) @file_get_contents(GOTV_CONTENT_DIR . $name), true);
    return is_array($v) ? $v : array();
}

function gotv_content_files(): array
{
    $out = array(
        'site' => gotv_content_json('site.json'),
        'categories' => array(),
        'pages' => array(),
        'posts' => array(),
        'menus' => array_intersect_key(gotv_content_json('menus.json'), GOTV_MENUS),
    );
    foreach (gotv_content_json('categories.json') as $slug => $cat) {
        if (is_array($cat) && !empty($cat['name'])) {
            $out['categories'][sanitize_title((string) $slug)] = $cat;
        }
    }
    foreach (gotv_content_json('pages.json') as $slug => $page) {
        $slug = sanitize_title((string) $slug);
        $html = gotv_content_html('pages/' . $slug . '.html');
        if ($slug !== '' && is_array($page) && !empty($page['title'])) {
            $out['pages'][$slug] = $page + array('content' => $html);
        }
    }
    return $out;
}

function gotv_content_html(string $rel): string
{
    $html = trim((string) @file_get_contents(GOTV_CONTENT_DIR . $rel));
    return (string) preg_replace_callback(
        '~<figure\b[^>]*>\s*<img\b[^>]*\bsrc="(/wp-content/uploads/[^"]+)"[^>]*>.*?</figure>\s*~s',
        fn ($m) => is_file(ABSPATH . ltrim($m[1], '/')) ? $m[0] : '',
        $html
    );
}

function gotv_content_fill(string $text): string
{
    return strtr($text, array(
        '{{site_name}}' => get_bloginfo('name') ?: GOTV_SITE['brand'],
        '{{home}}' => untrailingslashit(home_url()),
    ));
}

function gotv_content_settings(array $site, bool $first, array &$log): void
{
    global $wp_rewrite;
    $permalink = (string) ($site['permalink'] ?? '/%postname%/');
    if ($permalink !== '' && (string) get_option('permalink_structure') === '') {
        $wp_rewrite->set_permalink_structure($permalink);
        $log['permalink'] = 1;
    }
    if ($first && (string) get_option('timezone_string') === '' && (float) get_option('gmt_offset') === 0.0) {
        update_option('timezone_string', 'Asia/Ho_Chi_Minh');
    }
    if ($first) {
        foreach (array('date_format' => array('F j, Y', 'd/m/Y'), 'time_format' => array('g:i a', 'H:i')) as $key => [$stock, $ours]) {
            if (in_array((string) get_option($key), array($stock, __($stock)), true)) {
                update_option($key, $ours);
            }
        }
    }
    $tagline = (string) get_option('blogdescription');
    if (!empty($site['tagline']) && ($tagline === '' || in_array($tagline, array('Just another WordPress site', __('Just another WordPress site')), true))) {
        update_option('blogdescription', gotv_content_fill((string) $site['tagline']));
    }
    foreach ((array) ($site['options'] ?? array()) as $key => $value) {
        if (str_starts_with((string) $key, 'gotv_') && get_option($key, null) === null) {
            add_option($key, $value);
        }
    }
    if ($first && ($site['hide_samples'] ?? true)) {
        foreach (array('post' => 'hello-world', 'page' => 'sample-page') as $type => $slug) {
            $p = get_page_by_path(sanitize_title(_x($slug, 'Default post slug')) ?: $slug, OBJECT, $type) ?: get_page_by_path($slug, OBJECT, $type);
            if ($p && $p->post_status === 'publish' && $p->post_modified_gmt === $p->post_date_gmt) {
                wp_update_post(array('ID' => $p->ID, 'post_status' => 'draft'));
            }
        }
        $p = get_post((int) get_option('wp_page_for_privacy_policy'));
        if ($p && gotv_post_owner((int) $p->ID) === '' && str_contains($p->post_content, 'privacy-policy-tutorial') && $p->post_modified_gmt === $p->post_date_gmt) {
            wp_update_post(array('ID' => $p->ID, 'post_status' => 'draft', 'post_name' => $p->post_name . '-mau-wordpress'));
        }
    }
}

function gotv_content_reading(array $site, array $state, bool $apply, array &$log): void
{
    $id_of = function (string $slug) use ($state): int {
        $id = (int) ($state['pages'][$slug] ?? 0);
        return $id && get_post_status($id) === 'publish' ? $id : 0;
    };
    $bad = fn (int $id) => $id > 0 && (get_post_status($id) !== 'publish' || gotv_is_foreign($id));
    $front = $id_of((string) ($site['front_page'] ?? ''));
    $posts = $id_of((string) ($site['posts_page'] ?? ''));
    if ($apply || $bad((int) get_option('page_on_front')) || (get_option('show_on_front') === 'page' && !get_option('page_on_front'))) {
        update_option('show_on_front', $front ? 'page' : 'posts');
        update_option('page_on_front', $front);
        $log['reading'] = 1;
    }
    if ($apply || $bad((int) get_option('page_for_posts'))) {
        update_option('page_for_posts', $posts);
    }
    $privacy = $id_of((string) ($site['privacy_page'] ?? ''));
    if ($privacy && ($apply || $bad((int) get_option('wp_page_for_privacy_policy')))) {
        update_option('wp_page_for_privacy_policy', $privacy);
    }
}

function gotv_content_category(string $slug, array $cat, bool $apply, array &$log): int
{
    $term = get_term_by('slug', $slug, 'category');
    if (!$term) {
        $parent = !empty($cat['parent']) ? get_term_by('slug', (string) $cat['parent'], 'category') : null;
        $made = wp_insert_term((string) $cat['name'], 'category', array(
            'slug' => $slug,
            'description' => gotv_content_fill((string) ($cat['description'] ?? '')),
            'parent' => $parent ? (int) $parent->term_id : 0,
        ));
        if (is_wp_error($made)) {
            $log['failed'] = ($log['failed'] ?? 0) + 1;
            return 0;
        }
        $term = get_term((int) $made['term_id'], 'category');
        update_term_meta($term->term_id, GOTV_OWNER_META, GOTV_STORE);
        $log['categories'] = ($log['categories'] ?? 0) + 1;
    }
    if (!empty($cat['description']) && trim((string) $term->description) === '') {
        wp_update_term($term->term_id, 'category', array('description' => gotv_content_fill((string) $cat['description'])));
    }
    foreach (array('rank_math_title' => 'seo_title', 'rank_math_description' => 'desc', 'rank_math_focus_keyword' => 'kw') as $key => $field) {
        if (!empty($cat[$field]) && (string) get_term_meta($term->term_id, $key, true) === '') {
            update_term_meta($term->term_id, $key, gotv_content_fill((string) $cat[$field]));
        }
    }
    if ($apply && !empty($cat['default'])) {
        update_option('default_category', (int) $term->term_id);
    }
    return (int) $term->term_id;
}

function gotv_content_sum(string $title, string $content, string $excerpt): string
{
    return md5($title . "\n" . $content . "\n" . $excerpt);
}

function gotv_content_untouched(WP_Post $p): bool
{
    $sum = (string) get_post_meta($p->ID, GOTV_SUM_META, true);
    if ($sum === '') {
        return get_post_meta($p->ID, '_gotv_page_sum', true) === md5($p->post_content);
    }
    return $sum === gotv_content_sum($p->post_title, $p->post_content, $p->post_excerpt);
}

function gotv_content_post(string $type, string $slug, array $item, array $state, string $mode, int $author, array &$log): int
{
    if ($type !== 'page') { return 0; }
    $parent = 0;
    $path = $slug;
    if ($type === 'page' && !empty($item['parent'])) {
        $parent = (int) ($state['pages'][$item['parent']] ?? 0);
        $path = $parent ? get_page_uri($parent) . '/' . $slug : $slug;
    }
    $data = array(
        'post_title' => gotv_content_fill((string) $item['title']),
        'post_content' => gotv_content_fill((string) $item['content']),
        'post_excerpt' => gotv_content_fill((string) ($item['excerpt'] ?? '')),
    );
    $meta = array_filter(array(
        'rank_math_focus_keyword' => (string) ($item['kw'] ?? ''),
        'rank_math_title' => gotv_content_fill((string) ($item['seo_title'] ?? '')),
        'rank_math_description' => gotv_content_fill((string) ($item['desc'] ?? '')),
        '_wp_page_template' => (string) ($item['template'] ?? ''),
    ), 'strlen') + array_map(fn ($v) => is_string($v) ? gotv_content_fill($v) : $v, (array) ($item['meta'] ?? array()));
    $bucket = $type === 'page' ? 'pages' : 'posts';
    $known = (int) ($state[$bucket][$slug] ?? 0);
    $count = function (string $k) use (&$log): void {
        $log[$k] = ($log[$k] ?? 0) + 1;
    };

    $old = gotv_post_at($path, $type);
    if (!$old && $known && ($p = get_post($known)) && $p->post_type === $type
        && ($p->post_status === 'publish' || ($p->post_status !== 'trash' && gotv_post_owner($known) === GOTV_STORE))) {
        $old = $p;
    }
    if ($old) {
        if (gotv_post_owner((int) $old->ID) !== GOTV_STORE) {
            $count('kept');
            return (int) $old->ID;
        }
        $legacy = get_post_meta($old->ID, GOTV_SUM_META, true) === '' && trim($old->post_content) === $data['post_content'];
        if ($mode !== 'restore' && !$legacy && !gotv_content_untouched($old)) {
            gotv_own_post((int) $old->ID);
            foreach (array_diff_key($meta, array_flip(array('rank_math_focus_keyword', 'rank_math_title', 'rank_math_description'))) as $key => $value) {
                if (get_post_meta($old->ID, $key, true) === '') {
                    update_post_meta($old->ID, $key, $value);
                }
            }
            $count('kept');
            return (int) $old->ID;
        }
        $same = $old->post_title === $data['post_title'] && $old->post_content === $data['post_content'] && $old->post_excerpt === $data['post_excerpt'];
        if (!$same) {
            $id = wp_update_post(wp_slash(array('ID' => $old->ID) + $data), true);
            if (is_wp_error($id)) {
                $count('failed');
                return (int) $old->ID;
            }
            $count('updated');
        }
        $id = (int) $old->ID;
    } else {
        $gone = $known && (!($k = get_post($known)) || $k->post_status === 'trash' || gotv_post_owner($known) === GOTV_STORE);
        if ($gone && $mode === 'update') {
            $count('deleted');
            return $known;
        }
        $insert = $data + array(
            'post_type' => $type,
            'post_status' => 'publish',
            'post_name' => $slug,
            'post_parent' => $parent,
            'post_author' => $author,
            'menu_order' => (int) ($item['order'] ?? 0),
            'comment_status' => $type === 'page' ? 'closed' : get_default_comment_status('post'),
            'ping_status' => 'closed',
            'meta_input' => array(GOTV_OWNER_META => GOTV_STORE),
        );
        if ($type === 'post') {
            $i = (int) $item['seq'] + 1;
            $ts = time() - max(0, (int) $item['days_ago']) * DAY_IN_SECONDS - ((7 + 3 * $i) % 11) * HOUR_IN_SECONDS - (17 * $i % 60) * MINUTE_IN_SECONDS;
            $cats = array();
            foreach ((array) ($item['category'] ?? array()) as $c) {
                if ($t = get_term_by('slug', (string) $c, 'category')) {
                    $cats[] = (int) $t->term_id;
                }
            }
            $insert += array(
                'post_date' => get_date_from_gmt(gmdate('Y-m-d H:i:s', $ts)),
                'post_date_gmt' => gmdate('Y-m-d H:i:s', $ts),
                'post_category' => $cats ?: array((int) get_option('default_category')),
                'tags_input' => array_map('strval', (array) ($item['tags'] ?? array())),
            );
        }
        gotv_free_path($slug, $parent);
        $id = wp_insert_post(wp_slash($insert), true);
        if (is_wp_error($id) || !$id) {
            $count('failed');
            return 0;
        }
        $count('created');
    }
    foreach ($meta as $key => $value) {
        update_post_meta($id, $key, $value);
    }
    gotv_own_post((int) $id);
    $p = get_post($id);
    update_post_meta($id, GOTV_SUM_META, gotv_content_sum($p->post_title, $p->post_content, $p->post_excerpt));
    delete_post_meta($id, '_gotv_page_sum');
    return (int) $id;
}

function gotv_content_menu(string $location, array $menu, array $state, string $mode, array &$log): int
{
    $locations = (array) get_theme_mod('nav_menu_locations', array());
    $current = (int) ($locations[$location] ?? 0);
    $refill = fn (int $id) => gotv_menu_owner($id) === GOTV_STORE && ($mode === 'restore'
        || ($mode === 'activate' && !empty($log['created']) && count((wp_get_nav_menu_items($id) ?: array())) < gotv_content_menu_size((array) ($menu['items'] ?? array()))));
    if ($current && wp_get_nav_menu_object($current) && wp_get_nav_menu_items($current) && !$refill($current)) {
        return $current;
    }
    $menu_id = $current && wp_get_nav_menu_object($current) ? $current : gotv_own_menu($location);
    $menu_id = $menu_id ?: gotv_create_menu((string) ($menu['name'] ?? $location), $location);
    if (!$menu_id) {
        $log['failed'] = ($log['failed'] ?? 0) + 1;
        return 0;
    }
    if ($refill($menu_id)) {
        foreach ((array) get_objects_in_term($menu_id, 'nav_menu') as $old) {
            wp_delete_post((int) $old, true);
        }
    }
    if (!wp_get_nav_menu_items($menu_id)) {
        $pos = 0;
        $add = function (array $items, int $parent) use (&$add, &$pos, $menu_id, $state): void {
            foreach ($items as $item) {
                $args = gotv_content_menu_item((array) $item, $state);
                if (!$args) {
                    continue;
                }
                $id = wp_update_nav_menu_item($menu_id, 0, $args + array(
                    'menu-item-status' => 'publish',
                    'menu-item-position' => ++$pos,
                    'menu-item-parent-id' => $parent,
                ));
                if (!is_wp_error($id) && !empty($item['children'])) {
                    $add((array) $item['children'], (int) $id);
                }
            }
        };
        $add((array) ($menu['items'] ?? array()), 0);
        $log['menus'] = ($log['menus'] ?? 0) + 1;
    }
    $locations[$location] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);
    return $menu_id;
}

function gotv_content_menus_retire(array $used): void
{
    $widgets = array_column(array_filter((array) get_option('widget_nav_menu', array()), 'is_array'), 'nav_menu');
    foreach ((array) get_terms(array('taxonomy' => 'nav_menu', 'hide_empty' => false, 'fields' => 'ids', 'meta_key' => GOTV_OWNER_META, 'meta_value' => GOTV_STORE)) as $id) {
        $for = (string) get_term_meta((int) $id, '_theme_menu_location', true);
        if (!in_array((int) $id, $used, true) && !in_array((int) $id, array_map('intval', $widgets), true) && !str_starts_with($for, 'widget:')) {
            wp_delete_nav_menu((int) $id);
        }
    }
}

function gotv_content_menu_size(array $items): int
{
    return array_sum(array_map(fn ($item) => 1 + gotv_content_menu_size((array) ($item['children'] ?? array())), $items));
}

function gotv_content_menu_item(array $item, array $state): ?array
{
    $args = gotv_content_menu_target($item, $state);
    if ($args && !empty($item['classes'])) {
        $args['menu-item-classes'] = implode(' ', array_map('sanitize_html_class', preg_split('/\s+/', trim((string) $item['classes']))));
    }
    return $args;
}

function gotv_content_menu_target(array $item, array $state): ?array
{
    $title = gotv_content_fill((string) ($item['title'] ?? ''));
    foreach (array('page' => 'pages', 'post' => 'posts') as $type => $bucket) {
        if (!empty($item[$type])) {
            $id = (int) ($state[$bucket][$item[$type]] ?? 0);
            $id = $id && get_post_type($id) === $type && get_post_status($id) === 'publish' ? $id : (int) (gotv_post_by_path((string) $item[$type], $type)->ID ?? 0);
            return $id ? array('menu-item-type' => 'post_type', 'menu-item-object' => $type, 'menu-item-object-id' => $id, 'menu-item-title' => $title) : null;
        }
    }
    if (!empty($item['category'])) {
        $term = get_term_by('slug', (string) $item['category'], 'category');
        return $term ? array('menu-item-type' => 'taxonomy', 'menu-item-object' => 'category', 'menu-item-object-id' => $term->term_id, 'menu-item-title' => $title) : null;
    }
    if (!empty($item['view'])) {
        $item['url'] = (string) apply_filters('gotv_menu_view', '', (string) $item['view']);
    }
    if (!empty($item['url'])) {
        $url = (string) $item['url'];
        return array('menu-item-type' => 'custom', 'menu-item-url' => str_starts_with($url, '/') ? home_url($url) : $url, 'menu-item-title' => $title ?: $url);
    }
    return null;
}

add_action('template_redirect', function () {
    if (!is_404()) {
        return;
    }
    $path = trim(gotv_request_path(), '/');
    if ($path === '' || !preg_match('~^[a-z0-9-]+$~', $path)) {
        return;
    }
    $post = gotv_post_by_path($path, 'post');
    if ($post && $post->post_status === 'publish' && ($url = get_permalink($post)) && untrailingslashit((string) wp_parse_url($url, PHP_URL_PATH)) !== untrailingslashit((string) wp_parse_url(home_url('/' . $path), PHP_URL_PATH))) {
        wp_safe_redirect($url, 301);
        exit;
    }
}, 1);

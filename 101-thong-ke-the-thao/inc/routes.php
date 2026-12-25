<?php
defined('ABSPATH') || exit;

function s199_view(?array $set = null): array
{
    static $view = array('view' => '', 'key' => '', 'args' => array(), 'title' => '', 'lead' => '', 'desc' => '', 'html' => '', 'crumbs' => array(), 'index' => true, 'status' => 200, 'canonical' => '', 'ttl' => 300, 'schema' => array());
    if ($set !== null) {
        $view = array_merge($view, $set);
    }
    return $view;
}

function s199_view_page(string $key): int
{
    $slug = (string) (S199_SITE['views'][$key]['page'] ?? '');
    $id = $slug === '' ? 0 : (int) (s199_content_state()['pages'][$slug] ?? 0);
    return $id && get_post_status($id) === 'publish' ? $id : 0;
}

function s199_view_key(string $view, array $match = array()): string
{
    $spare = '';
    foreach (S199_SITE['views'] as $key => $set) {
        if (($set['view'] ?? $key) !== $view || array_diff_assoc($match, $set['args'] ?? array())) {
            continue;
        }
        if ($match || empty($set['args'])) {
            return (string) $key;
        }
        $spare = $spare !== '' ? $spare : (string) $key;
    }
    return $spare;
}

function s199_view_link(string $key, string $tail = ''): string
{
    $id = s199_view_page($key);
    return $id ? (string) get_permalink($id) . ($tail !== '' ? $tail . '/' : '') : '';
}

function s199_tail(string $view, array $args): string
{
    $args = array_values(array_filter($args, fn ($v) => (string) $v !== ''));
    if (!$args) {
        return '';
    }
    if ($view === 'es-match') {
        return str_replace('-', '', (string) $args[0]) . '-' . $args[1] . '-' . s199_slug((string) $args[2]);
    }
    $last = (string) array_pop($args);
    return implode('-', array_merge($args, array(s199_day_ok($last) ? $last : s199_slug($last))));
}

function s199_url(string $view, array $args = array()): string
{
    static $memo = array();
    $id = $view . '|' . implode('|', $args);
    if (isset($memo[$id])) {
        return $memo[$id];
    }
    if ($view === 'vl-draw') {
        $url = ($args[1] ?? '') !== '' ? s199_view_link(s199_view_key('vl-game', array('game' => $args[0])), 'ky-' . $args[1]) : '';
    } elseif ($view === 'vl-game') {
        $url = s199_view_link(s199_view_key('vl-game', array('game' => $args[0] ?? '')));
    } elseif ($view === 'lot-region') {
        $url = s199_view_link(s199_view_key('lot-region', array('region' => $args[0] ?? '')), (string) ($args[1] ?? ''));
    } elseif (in_array($view, array('league', 'standings', 'scorers', 'stats', 'form', 'rounds'), true) && $args) {
        $key = s199_view_key($view, array('league' => (int) $args[0]));
        $open = s199_view_key($view);
        $url = $key !== '' ? s199_view_link($key) : ($open !== '' && empty(S199_SITE['views'][$open]['args']['league']) ? s199_view_link($open, s199_tail($view, $args)) : '');
    } else {
        $url = s199_view_link(s199_view_key($view), s199_tail($view, $args));
    }
    return $memo[$id] = $url;
}

function s199_tail_id(string $tail): array
{
    return preg_match('/^(\d{1,7})(?:-([a-z0-9-]*))?$/D', $tail, $m) ? array((int) $m[1], (string) ($m[2] ?? '')) : array(0, '');
}

add_filter('query_vars', fn ($vars) => array_merge($vars, array('s199_tail')));

add_action('init', function () {
    if (!s199_is_active()) {
        return;
    }
    foreach (array_keys(S199_SITE['views']) as $key) {
        $id = s199_view_page((string) $key);
        if ($id && (int) get_option('page_on_front') !== $id) {
            $path = get_page_uri($id);
            add_rewrite_rule('^' . preg_quote($path, '~') . '/([a-z0-9-]{1,160})/?$', 'index.php?pagename=' . $path . '&s199_tail=$matches[1]', 'top');
        }
    }
}, 35);

add_action('post_updated', function (int $id, WP_Post $now, WP_Post $old) {
    if ($now->post_type === 'page' && $now->post_name !== $old->post_name && s199_post_owner($id) === S199_STORE) {
        delete_option('rewrite_rules');
    }
}, 10, 3);

add_filter('redirect_canonical', fn ($url) => get_query_var('s199_tail') ? false : $url);

function s199_view_start(): void
{
    if (!is_page() || is_front_page()) {
        return;
    }
    $id = (int) get_queried_object_id();
    $slug = array_search($id, array_map('intval', s199_content_state()['pages'] ?? array()), true);
    $tail = (string) get_query_var('s199_tail');
    $key = '';
    foreach (S199_SITE['views'] as $name => $set) {
        if ($slug !== false && $set['page'] === $slug) {
            $key = (string) $name;
        }
    }
    $post = get_post($id);
    if ($key === '') {
        s199_view(array('view' => $slug === false ? '' : 'doc', 'title' => get_the_title($post), 'lead' => $post->post_excerpt, 'index' => trim($post->post_content) !== '', 'ttl' => 3600));
        $tail !== '' && s199_view_lost();
        return;
    }
    $set = S199_SITE['views'][$key];
    $name = (string) ($set['view'] ?? $key);
    $fn = 's199_view_' . str_replace('-', '_', $name);
    $base = array('view' => $name, 'key' => $key, 'args' => $set['args'] ?? array(), 'title' => get_the_title($post), 'lead' => $post->post_excerpt, 'canonical' => (string) get_permalink($id) . ($tail !== '' ? $tail . '/' : ''), 'crumbs' => $tail !== '' ? array(array(get_the_title($post), (string) get_permalink($id))) : array());
    s199_view($base);
    $out = $fn($base['args'], $tail);
    if ($out === null) {
        s199_view_lost();
        return;
    }
    if (!empty($out['go'])) {
        wp_safe_redirect($out['go'], 301);
        exit;
    }
    $view = s199_view($out);
    if ($view['status'] !== 200) {
        status_header($view['status']);
        $view['status'] === 503 && header('Retry-After: 120');
        s199_view(array('index' => false));
    }
    s199_cache_headers($view['ttl']);
}
add_action('template_redirect', 's199_view_start', 5);

function s199_view_lost(): void
{
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
    s199_view(array('view' => '', 'index' => false, 'canonical' => ''));
}

add_action('template_redirect', function () {
    if (is_front_page() && !is_paged()) {
        s199_view(array('view' => 'home', 'ttl' => 60));
        s199_cache_headers(60);
    }
}, 6);

function s199_problem(array $feed, string $missing): array
{
    $lost = $feed['state'] === 'error';
    return array('status' => $lost ? 503 : 200, 'index' => false, 'html' => s199_state($feed, $missing), 'ttl' => 30);
}

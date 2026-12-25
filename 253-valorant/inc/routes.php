<?php
defined('ABSPATH') || exit;

function s187_view(?array $set = null): array
{
    static $view = array('view' => '', 'key' => '', 'args' => array(), 'title' => '', 'lead' => '', 'desc' => '', 'html' => '', 'crumbs' => array(), 'index' => true, 'status' => 200, 'canonical' => '', 'ttl' => 300, 'schema' => array());
    if ($set !== null) {
        $view = array_merge($view, $set);
    }
    return $view;
}

function s187_view_page(string $key): int
{
    $slug = (string) (S187_SITE['views'][$key]['page'] ?? '');
    $id = $slug === '' ? 0 : (int) (s187_content_state()['pages'][$slug] ?? 0);
    return $id && get_post_status($id) === 'publish' ? $id : 0;
}

function s187_view_key(string $view, array $match = array()): string
{
    $spare = '';
    foreach (S187_SITE['views'] as $key => $set) {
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

function s187_view_link(string $key, string $tail = ''): string
{
    $id = s187_view_page($key);
    return $id ? (string) get_permalink($id) . ($tail !== '' ? $tail . '/' : '') : '';
}

function s187_tail(string $view, array $args): string
{
    $args = array_values(array_filter($args, fn ($v) => (string) $v !== ''));
    if (!$args) {
        return '';
    }
    if ($view === 'es-match') {
        return str_replace('-', '', (string) $args[0]) . '-' . $args[1] . '-' . s187_slug((string) $args[2]);
    }
    $last = (string) array_pop($args);
    return implode('-', array_merge($args, array(s187_day_ok($last) ? $last : s187_slug($last))));
}

function s187_url(string $view, array $args = array()): string
{
    static $memo = array();
    $id = $view . '|' . implode('|', $args);
    if (isset($memo[$id])) {
        return $memo[$id];
    }
    if ($view === 'vl-draw') {
        $url = ($args[1] ?? '') !== '' ? s187_view_link(s187_view_key('vl-game', array('game' => $args[0])), 'ky-' . $args[1]) : '';
    } elseif ($view === 'vl-game') {
        $url = s187_view_link(s187_view_key('vl-game', array('game' => $args[0] ?? '')));
    } elseif ($view === 'lot-region') {
        $url = s187_view_link(s187_view_key('lot-region', array('region' => $args[0] ?? '')), (string) ($args[1] ?? ''));
    } elseif (in_array($view, array('league', 'standings', 'scorers', 'stats', 'form', 'rounds'), true) && $args) {
        $key = s187_view_key($view, array('league' => (int) $args[0]));
        $open = s187_view_key($view);
        $url = $key !== '' ? s187_view_link($key) : ($open !== '' && empty(S187_SITE['views'][$open]['args']['league']) ? s187_view_link($open, s187_tail($view, $args)) : '');
    } else {
        $url = s187_view_link(s187_view_key($view), s187_tail($view, $args));
    }
    return $memo[$id] = $url;
}

add_filter('query_vars', fn ($vars) => array_merge($vars, array('s187_tail')));

add_action('init', function () {
    if (!s187_is_active()) {
        return;
    }
    foreach (array_keys(S187_SITE['views']) as $key) {
        $id = s187_view_page((string) $key);
        if ($id && (int) get_option('page_on_front') !== $id) {
            $path = get_page_uri($id);
            add_rewrite_rule('^' . preg_quote($path, '~') . '/([a-z0-9-]{1,160})/?$', 'index.php?pagename=' . $path . '&s187_tail=$matches[1]', 'top');
        }
    }
}, 35);

add_action('post_updated', function (int $id, WP_Post $now, WP_Post $old) {
    if ($now->post_type === 'page' && $now->post_name !== $old->post_name && s187_post_owner($id) === S187_STORE) {
        delete_option('rewrite_rules');
    }
}, 10, 3);

add_filter('redirect_canonical', fn ($url) => get_query_var('s187_tail') ? false : $url);

function s187_view_start(): void
{
    if (!is_page() || is_front_page()) {
        return;
    }
    $id = (int) get_queried_object_id();
    $slug = array_search($id, array_map('intval', s187_content_state()['pages'] ?? array()), true);
    $tail = (string) get_query_var('s187_tail');
    $key = '';
    foreach (S187_SITE['views'] as $name => $set) {
        if ($slug !== false && $set['page'] === $slug) {
            $key = (string) $name;
        }
    }
    $post = get_post($id);
    if ($key === '') {
        s187_view(array('view' => $slug === false ? '' : 'doc', 'title' => get_the_title($post), 'lead' => $post->post_excerpt, 'index' => trim($post->post_content) !== '', 'ttl' => 3600));
        $tail !== '' && s187_view_lost();
        return;
    }
    $set = S187_SITE['views'][$key];
    $name = (string) ($set['view'] ?? $key);
    $fn = 's187_view_' . str_replace('-', '_', $name);
    $base = array('view' => $name, 'key' => $key, 'args' => $set['args'] ?? array(), 'title' => get_the_title($post), 'lead' => $post->post_excerpt, 'canonical' => (string) get_permalink($id) . ($tail !== '' ? $tail . '/' : ''), 'crumbs' => $tail !== '' ? array(array(get_the_title($post), (string) get_permalink($id))) : array());
    s187_view($base);
    $out = $fn($base['args'], $tail);
    if ($out === null) {
        s187_view_lost();
        return;
    }
    if (!empty($out['go'])) {
        wp_safe_redirect($out['go'], 301);
        exit;
    }
    $view = s187_view($out);
    if ($view['status'] !== 200) {
        status_header($view['status']);
        $view['status'] === 503 && header('Retry-After: 120');
        s187_view(array('index' => false));
    }
    s187_cache_headers($view['ttl']);
}
add_action('template_redirect', 's187_view_start', 5);

function s187_view_lost(): void
{
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    nocache_headers();
    s187_view(array('view' => '', 'index' => false, 'canonical' => ''));
}

add_action('template_redirect', function () {
    if (is_front_page() && !is_paged()) {
        s187_view(array('view' => 'home', 'ttl' => 60));
        s187_cache_headers(60);
    }
}, 6);

function s187_problem(array $feed, string $missing): array
{
    $lost = $feed['state'] === 'error';
    return array('status' => $lost ? 503 : 200, 'index' => false, 'html' => s187_state($feed, $missing), 'ttl' => 30);
}

<?php
defined('ABSPATH') || exit;

const XTT_VISITS_BEAT = 45;
const XTT_VISITS_MAP = 2048;
const XTT_VISITS_OPTION = '1gom_visits';
const XTT_VISITS_META = '_1gom_views';

function xtt_visits_store(): string
{
    static $kind = null;
    return $kind ??= wp_using_ext_object_cache() ? 'cache' : 'file';
}

function xtt_visits_key(string $name): string
{
    return 'v' . substr(md5(home_url()), 0, 8) . '-' . $name;
}

function xtt_visits_bump(string $name, int $ttl): int
{
    $key = xtt_visits_key($name);
    wp_cache_add($key, 0, 'xtt_visits', $ttl);
    return (int) wp_cache_incr($key, 1, 'xtt_visits');
}

function xtt_visits_peek(string $name): ?int
{
    $value = wp_cache_get(xtt_visits_key($name), 'xtt_visits');
    return $value === false ? null : (int) $value;
}

function xtt_visits_put(string $name, int $value, int $ttl): void
{
    wp_cache_set(xtt_visits_key($name), $value, 'xtt_visits', $ttl);
}

function xtt_visits_path(): string
{
    return WP_CONTENT_DIR . '/cache/' . xtt_visits_key('online') . '.json';
}

function xtt_visits_file(callable $change): array
{
    $dir = dirname(xtt_visits_path());
    if (!is_dir($dir) && !wp_mkdir_p($dir)) {
        return array();
    }
    $handle = @fopen(xtt_visits_path(), 'c+');
    if (!$handle) {
        return array();
    }
    flock($handle, LOCK_EX);
    $state = $change((array) json_decode((string) stream_get_contents($handle), true));
    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, (string) wp_json_encode($state));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    return $state;
}

function xtt_visits_spot(string $who): string
{
    if (!preg_match('/^[a-f0-9]{16}$/D', $who)) {
        $who = (string) ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
    }
    return hash_hmac('md5', $who, wp_salt('nonce'));
}

function xtt_visits_mark(string $map, string $spot): string
{
    $map = strlen($map) === XTT_VISITS_MAP ? $map : str_repeat("\0", XTT_VISITS_MAP);
    $bit = hexdec(substr($spot, 0, 8)) % (XTT_VISITS_MAP * 8);
    $map[$bit >> 3] = chr(ord($map[$bit >> 3]) | 1 << ($bit & 7));
    return $map;
}

function xtt_visits_people(string $map): int
{
    $size = XTT_VISITS_MAP * 8;
    $set = 0;
    foreach (count_chars($map, 1) as $byte => $times) {
        $set += substr_count(decbin($byte), '1') * $times;
    }
    return (int) round(-$size * log(max(1, $size - $set) / $size));
}

function xtt_visits_online(string $who): int
{
    $now = intdiv(time(), XTT_VISITS_BEAT);
    $spot = xtt_visits_spot($who);
    if (xtt_visits_store() !== 'file') {
        $new = wp_cache_add(xtt_visits_key('s' . $now . substr($spot, 0, 16)), 1, 'xtt_visits', 2 * XTT_VISITS_BEAT);
        $count = $new ? xtt_visits_bump("on$now", 3 * XTT_VISITS_BEAT) : (int) xtt_visits_peek("on$now");
        return max(1, $count, (int) xtt_visits_peek('on' . ($now - 1)));
    }
    $seen = '';
    xtt_visits_file(function (array $s) use ($now, $spot, &$seen): array {
        $at = (int) ($s['b'] ?? 0);
        $map = fn (string $k): string => str_pad((string) base64_decode(is_string($s[$k] ?? null) ? $s[$k] : ''), XTT_VISITS_MAP, "\0");
        $past = $at === $now ? $map('p') : ($at === $now - 1 ? $map('n') : $map(''));
        $here = xtt_visits_mark($at === $now ? $map('n') : '', $spot);
        $seen = $past | $here;
        $s['p'] = base64_encode($past);
        $s['n'] = base64_encode($here);
        $s['b'] = $now;
        return $s;
    });
    return max(1, xtt_visits_people($seen));
}

function xtt_visits_kept(): ?int
{
    if (xtt_visits_store() !== 'file') {
        return xtt_visits_peek('total');
    }
    $state = (array) json_decode((string) @file_get_contents(xtt_visits_path()), true);
    return isset($state['t']) && (int) ($state['at'] ?? 0) > time() - 60 ? (int) $state['t'] : null;
}

function xtt_visits_keep(int $total): void
{
    if (xtt_visits_store() !== 'file') {
        xtt_visits_put('total', $total, 60);
        return;
    }
    xtt_visits_file(fn (array $s): array => array('t' => $total, 'at' => time()) + $s);
}

function xtt_visits_total(bool $add): int
{
    global $wpdb;
    $kept = $add ? null : xtt_visits_kept();
    if ($kept !== null) {
        return $kept;
    }
    $sql = $wpdb->prepare("UPDATE {$wpdb->options} SET option_value = option_value + 1 WHERE option_name = %s", XTT_VISITS_OPTION);
    if ($add && !$wpdb->query($sql) && !add_option(XTT_VISITS_OPTION, '1', '', false)) {
        $wpdb->query($sql);
    }
    $total = (int) $wpdb->get_var($wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", XTT_VISITS_OPTION));
    xtt_visits_keep($total);
    return $total;
}

function xtt_visits_post(int $id): ?int
{
    if (get_post_type($id) !== 'post' || get_post_status($id) !== 'publish') {
        return null;
    }
    global $wpdb;
    $sql = $wpdb->prepare("UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = %s", $id, XTT_VISITS_META);
    if (!$wpdb->query($sql) && !add_post_meta($id, XTT_VISITS_META, '1', true)) {
        $wpdb->query($sql);
    }
    wp_cache_delete($id, 'post_meta');
    return (int) $wpdb->get_var($wpdb->prepare("SELECT meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key = %s", $id, XTT_VISITS_META));
}

function xtt_visits_fair(): bool
{
    if (xtt_visits_store() === 'file') {
        return true;
    }
    $who = substr(md5((string) ($_SERVER['REMOTE_ADDR'] ?? '') . wp_salt('nonce')), 0, 12);
    return xtt_visits_bump('r' . $who . intdiv(time(), 60), 70) <= 240;
}

function xtt_visits_answer(WP_REST_Request $request): WP_REST_Response
{
    $hit = $request['k'] === 'hit' && xtt_visits_fair();
    $out = array('online' => xtt_visits_online((string) $request['s']), 'total' => xtt_visits_total($hit));
    $views = $hit && $request['p'] ? xtt_visits_post((int) $request['p']) : null;
    if ($views !== null) {
        $out['views'] = $views;
    }
    $response = new WP_REST_Response($out);
    $response->header('Cache-Control', 'no-store, max-age=0');
    return $response;
}

add_action('rest_api_init', function () {
    register_rest_route('1gom/v1', '/visits', array(
        'methods' => 'POST',
        'callback' => 'xtt_visits_answer',
        'permission_callback' => '__return_true',
        'args' => array(
            'k' => array('type' => 'string', 'enum' => array('hit', 'ping'), 'required' => true),
            'p' => array('type' => 'integer', 'minimum' => 0, 'default' => 0),
            's' => array('type' => 'string', 'default' => ''),
        ),
    ));
});

function xtt_visits_title(string $html): ?int
{
    $open = stripos($html, '<h1');
    if ($open !== false && str_contains(substr($html, $open, 60), 'data-page-h1')) {
        $main = stripos($html, '<main', $open);
        $close = $main === false ? false : stripos($html, '</h2>', $main);
    } else {
        $close = stripos($html, '</h1>');
    }
    return $close === false ? null : $close + 5;
}

function xtt_visits_place(string $html): string
{
    $end = strripos($html, '</footer>');
    if ($end === false || stripos($html, '<body') === false) {
        return $html;
    }
    $post = is_singular('post') ? (int) get_queried_object_id() : 0;
    $box = '<div class="xtt-footcount" data-visits="' . esc_url(rest_url('1gom/v1/visits')) . '"' . ($post ? ' data-post="' . $post . '"' : '') . (is_404() ? ' data-quiet' : '') . ' hidden>'
        . '<span>Online: <b data-online></b></span><span>Tổng: <b data-total></b></span></div>';
    $html = substr_replace($html, $box, $end, 0);
    $title = $post ? xtt_visits_title($html) : null;
    if ($title !== null) {
        $eye = '<p class="xtt-viewcount" data-seen="" title="Lượt xem"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg><span data-seen-count></span></p>';
        $html = substr_replace($html, $eye, $title, 0);
    }
    return $html;
}

add_action('template_redirect', function () {
    if (is_feed() || is_robots() || is_trackback() || is_embed() || is_customize_preview()) {
        return;
    }
    ob_start('xtt_visits_place');
    add_action('wp_enqueue_scripts', function () {
        wp_enqueue_style('xtt-footcount', xtt_theme_file_url('assets/css/visits.css'), array(), null);
        wp_enqueue_script('xtt-footcount', xtt_theme_file_url('assets/js/visits.js'), array(), null, array('in_footer' => true, 'strategy' => 'defer'));
    }, 1000);
});

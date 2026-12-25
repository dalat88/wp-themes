<?php
defined('ABSPATH') || exit;

function s192_state_code(array $e): string
{
    return array('ns' => 'NS', 'live' => 'LIVE', 'ft' => 'FT', 'off' => 'PST', 'unk' => '?')[$e['state']];
}

function s192_ui_event(array $e): string
{
    $when = $e['state'] === 'live' ? $e['label'] : s192_time('H:i', $e['ts']);
    return s192_event_open($e, 's192-stroke')
        . '<span class="s192-stroke-when"><b>' . esc_html($when) . '</b><small>' . esc_html(s192_time('d/m', $e['ts'])) . '</small></span>'
        . '<span class="s192-stroke-home' . ($e['home']['win'] ? ' s192-stroke-won' : '') . '"><span>' . esc_html($e['home']['name']) . '</span>' . s192_logo($e['home'], 20) . '</span>'
        . '<span class="s192-stroke-score">' . esc_html(s192_event_score($e, ':')) . '</span>'
        . '<span class="s192-stroke-away' . ($e['away']['win'] ? ' s192-stroke-won' : '') . '">' . s192_logo($e['away'], 20) . '<span>' . esc_html($e['away']['name']) . '</span></span>'
        . '<span class="s192-stroke-code" title="' . esc_attr($e['label']) . '">' . esc_html(s192_state_code($e)) . '</span>'
        . s192_event_close($e);
}

function s192_ui_post(array $p): string
{
    return '<article class="s192-item"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s192_time('c', $p['ts'])) . '">' . esc_html(s192_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s192_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s192-document-head">' . s192_crumbs() . '<h1 class="s192-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s192-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s192_paint(string $json): string
{
    return (string) preg_replace_callback('/(&quot;.*?&quot;)(\s*:)?|(?<=[\s\[])(-?\d+(?:\.\d+)?|true|false|null)(?=[,\s]|$)/u', function (array $m): string {
        if ($m[1] === '') {
            return '<i class="s192-json-num">' . $m[3] . '</i>';
        }
        return ($m[2] ?? '') !== '' ? '<i class="s192-json-key">' . $m[1] . '</i>' . $m[2] : '<i class="s192-json-text">' . $m[1] . '</i>';
    }, esc_html($json));
}

function s192_json(array $data): string
{
    return (string) wp_json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
}

function s192_api_sample(string $path): string
{
    $real = s192_api_fill($path);
    $feed = S192_Feed::get($real);
    if (!$feed['data']) {
        return '<div class="s192-pin"><p><b>GET</b> <code>' . esc_html(S192_HOST . $real) . '</code></p>' . s192_state($feed, 'Máy chủ chưa có tệp cho đường dẫn này.') . '</div>';
    }
    $size = strlen((string) wp_json_encode($feed['data']));
    return s192_console(S192_HOST . $real, s192_json(s192_api_trim($feed['data'])), 'Đã cắt bớt. Gọi lúc ' . s192_time('H:i:s d/m/Y', $feed['at']) . ', tệp đủ khoảng ' . s192_number($size / 1024) . ' KB.');
}

function s192_console(string $url, string $json, string $note = ''): string
{
    return '<div class="s192-pin"><p><b>GET</b> <code>' . esc_html($url) . '</code><button type="button" data-copy>Chép JSON</button></p><pre tabindex="0"><code>' . s192_paint($json) . '</code></pre>' . ($note !== '' ? '<p class="s192-clue">' . esc_html($note) . '</p>' : '') . '</div>';
}

function s192_row_fields(array $row): array
{
    $keep = array('id', 'ts', 'dt', 'tm', 'lg', 'ss', 'rd', 'h', 'a', 'gh', 'ga', 'sts', 'el', 'vid');
    return array_intersect_key($row, array_flip($keep));
}

function s192_route_list(): string
{
    $html = '';
    $key = s192_view_key('api-docs');
    foreach (s192_api_routes() as $path => [, $name, $fresh]) {
        $slug = s192_slug((string) preg_replace('~\{[^}]+\}|\.json~u', '', str_replace('/', ' ', $path)));
        $html .= '<li><a href="' . esc_url(s192_view_link($key, $slug)) . '"><b>GET</b><code>/' . esc_html($path) . '</code><span>' . esc_html($name) . '</span><small>' . esc_html($fresh) . '</small></a></li>';
    }
    return '<ul class="s192-paths">' . $html . '</ul>';
}

function s192_chapters(): string
{
    $html = '';
    foreach (s192_post_cats() as $i => $c) {
        $rows = '';
        foreach (s192_posts(3, $c['slug']) as $k => $p) {
            $rows .= '<li><a href="' . esc_url($p['url']) . '"><i>' . ($i + 1) . '.' . ($k + 1) . '</i>' . esc_html($p['title']) . '</a></li>';
        }
        $html .= $rows === '' ? '' : '<section><h3><a href="' . esc_url($c['url']) . '">' . esc_html($c['name']) . '</a></h3><ol>' . $rows . '</ol></section>';
    }
    return '<div class="s192-chapters">' . $html . '</div>';
}

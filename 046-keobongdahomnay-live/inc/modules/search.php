<?php
defined('ABSPATH') || exit;

const KBL_SEARCH_TYPES = array(
    'tat-ca' => 'Tất cả',
    'lich' => 'Lịch thi đấu',
    'ket-qua' => 'Kết quả',
    'keo' => 'Tỷ lệ kèo',
    'giai-dau' => 'Giải đấu',
    'bxh' => 'Bảng xếp hạng',
    'bai-viet' => 'Bài viết',
);
const KBL_SEARCH_TTL = 600;

function kbl_search_norm(string $s): string
{
    $s = strtolower(remove_accents(html_entity_decode($s, ENT_QUOTES, 'UTF-8')));
    return trim((string) preg_replace('/[^a-z0-9]+/', ' ', $s));
}

function kbl_search_type(): string
{
    $t = sanitize_key((string) ($_GET['loai'] ?? ''));
    return isset(KBL_SEARCH_TYPES[$t]) ? $t : 'tat-ca';
}

function kbl_search_hit(string $hay, array $words): bool
{
    foreach ($words as $w) {
        if (strpos($hay, ' ' . $w) === false) {
            return false;
        }
    }
    return true;
}

function kbl_search_file(): string
{
    return kbl_store_dir('search') . '/index.bin';
}

function kbl_search_index(): array
{
    static $memo = null;
    if ($memo !== null) {
        return $memo;
    }
    $file = kbl_search_file();
    $data = is_file($file) ? @unserialize((string) file_get_contents($file), array('allowed_classes' => false)) : null;
    if (is_array($data) && ($data['v'] ?? 0) === 2) {
        if (($data['day'] ?? '') !== kbl_today() || filemtime($file) < time() - KBL_SEARCH_TTL) {
            $lock = $file . '.lock';
            if (!is_file($lock) || filemtime($lock) < time() - 120) {
                @touch($lock);
                register_shutdown_function(function () use ($file, $lock) {
                    kbl_finish_request();
                    kbl_search_build($file);
                    @unlink($lock);
                });
            }
        }
        return $memo = $data;
    }
    return $memo = kbl_search_build($file);
}

add_action('kbl_api_warm', function () {
    $file = kbl_search_file();
    if (!is_file($file) || kbl_time((int) filemtime($file), 'Y-m-d') !== kbl_today()) {
        kbl_search_build($file);
    }
}, 20);

function kbl_search_row(string $row): array
{
    $m = @unserialize($row, array('allowed_classes' => false));
    return is_array($m) ? $m : array();
}

function kbl_search_build(string $file): array
{
    $idx = array('v' => 2, 'fx' => array(), 'fk' => array(), 'od' => array(), 'ok' => array(), 'leagues' => array(), 'day' => kbl_today());
    $key = fn (array $m, array $lg) => ' ' . kbl_search_norm($m['home']['name'] . ' ' . $m['away']['name'] . ' ' . ($lg['name'] ?? '') . ' ' . ($lg['name_en'] ?? '') . ' ' . ($lg['country'] ?? '')) . ' ';
    $paths = array_merge(
        array_map(fn ($i) => 'fixtures/' . kbl_today('Ymd', $i) . '.json', range(-6, 6)),
        array_map(fn ($i) => 'odds/' . kbl_today('Ymd', $i) . '.json', range(KBL_ODDS_FROM, KBL_ODDS_TO))
    );
    KBL_API::prefetch($paths);
    for ($i = -6; $i <= 6; $i++) {
        $feed = kbl_match_feed('fixtures/' . kbl_today('Ymd', $i) . '.json');
        if (is_wp_error($feed)) {
            continue;
        }
        $idx['leagues'] += $feed['leagues'];
        foreach ($feed['matches'] as $m) {
            KBL_API::remember((int) $m['id'], (int) $m['league']);
            $idx['fx'][] = serialize($m);
            $idx['fk'][] = $key($m, $feed['leagues'][$m['league']] ?? array());
        }
    }
    for ($i = KBL_ODDS_FROM; $i <= KBL_ODDS_TO; $i++) {
        $odds = kbl_odds(kbl_today('Ymd', $i));
        if (is_wp_error($odds)) {
            continue;
        }
        foreach ($odds['groups'] as $g) {
            $idx['leagues'][$g['league']['id']] ??= $g['league'];
            foreach ($g['matches'] as $m) {
                $idx['od'][] = serialize($m);
                $idx['ok'][] = $key($m, $g['league']);
            }
        }
    }
    $tmp = $file . '.' . wp_generate_password(6, false) . '.tmp';
    if (@file_put_contents($tmp, serialize($idx)) !== false) {
        @rename($tmp, $file);
    }
    return $idx;
}

function kbl_search_find(string $type, string $q, int $limit = 0): array
{
    $words = array_values(array_filter(explode(' ', kbl_search_norm($q)), fn ($w) => $w !== ''));
    if (!$words) {
        return array('items' => array(), 'total' => 0);
    }
    $items = array();
    switch ($type) {
        case 'lich':
        case 'ket-qua':
            $idx = kbl_search_index();
            $done = $type === 'ket-qua';
            $start = strtotime(kbl_today() . ' 00:00:00 ' . wp_timezone_string());
            foreach ($idx['fk'] as $i => $k) {
                if (!kbl_search_hit($k, $words)) {
                    continue;
                }
                $m = kbl_search_row($idx['fx'][$i]);
                $state = kbl_state($m);
                if ($done ? in_array($state, array('done', 'off', 'live', 'ht'), true) : ($state === 'ns' && $m['ts'] >= $start)) {
                    $items[] = $m;
                }
            }
            $rank = function (array $m) use ($words, $done) {
                $team = kbl_search_hit(' ' . kbl_search_norm($m['home']['name'] . ' ' . $m['away']['name']) . ' ', $words) ? 0 : 1;
                $big = isset(kbl_featured()[$m['league']]) ? 0 : 1;
                return array($team, $big, $done ? -$m['ts'] : $m['ts']);
            };
            usort($items, fn ($a, $b) => $rank($a) <=> $rank($b));
            break;
        case 'keo':
            $idx = kbl_search_index();
            foreach ($idx['ok'] as $i => $k) {
                if (kbl_search_hit($k, $words)) {
                    $m = kbl_search_row($idx['od'][$i]);
                    if ($m && $m['ts'] > time() - 2 * HOUR_IN_SECONDS) {
                        $items[] = $m;
                    }
                }
            }
            usort($items, fn ($a, $b) => array(isset(kbl_featured()[$a['league']]) ? 0 : 1, $a['ts']) <=> array(isset(kbl_featured()[$b['league']]) ? 0 : 1, $b['ts']));
            break;
        case 'giai-dau':
            foreach (kbl_catalog() as $l) {
                if (kbl_search_hit(' ' . kbl_search_norm($l['name'] . ' ' . ($l['name_en'] ?? '') . ' ' . ($l['country'] ?? '')) . ' ', $words)) {
                    $items[] = $l;
                }
            }
            usort($items, fn ($a, $b) => strcmp(kbl_league_rank($a), kbl_league_rank($b)));
            break;
        case 'bxh':
            $map = kbl_standings_map();
            foreach ($map as $id => $l) {
                if (kbl_search_hit(' ' . kbl_search_norm($l['name'] . ' ' . ($l['name_en'] ?? '') . ' ' . ($l['country'] ?? '')) . ' ', $words)) {
                    $items[$id] = array('league' => $l, 'team' => '');
                }
            }
            $idx = kbl_search_index();
            foreach ($idx['fk'] as $i => $k) {
                if (!kbl_search_hit($k, $words)) {
                    continue;
                }
                $m = kbl_search_row($idx['fx'][$i]);
                if (!$m || isset($items[$m['league']]) || !isset($map[$m['league']])) {
                    continue;
                }
                foreach (array('home', 'away') as $side) {
                    if (kbl_search_hit(' ' . kbl_search_norm($m[$side]['name']) . ' ', $words)) {
                        $items[$m['league']] = array('league' => $map[$m['league']], 'team' => $m[$side]);
                        break;
                    }
                }
            }
            $items = array_values($items);
            usort($items, fn ($a, $b) => strcmp(kbl_league_rank($a['league']), kbl_league_rank($b['league'])));
            break;
        case 'bai-viet':
            $query = new WP_Query(array('s' => $q, 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $limit ?: 20, 'no_found_rows' => false, 'ignore_sticky_posts' => true));
            return array('items' => $query->posts, 'total' => (int) $query->found_posts);
    }
    $total = count($items);
    return array('items' => $limit ? array_slice($items, 0, $limit) : $items, 'total' => $total);
}

function kbl_search_render(string $type, array $found, bool $compact = false): string
{
    $items = $found['items'];
    if (!$items) {
        return '';
    }
    switch ($type) {
        case 'lich':
        case 'ket-qua':
            $leagues = kbl_search_index()['leagues'];
            if ($compact) {
                return '<div class="kbl-returns-clash">' . implode('', array_map(fn ($m) => kbl_match_html($m, array('date' => true)), $items)) . '</div>';
            }
            $groups = array();
            foreach ($items as $m) {
                $lid = $m['league'];
                $groups[$lid] ??= array('league' => $leagues[$lid] ?? kbl_league_record(array('id' => $lid)), 'matches' => array());
                $groups[$lid]['matches'][] = $m;
            }
            return '<div class="kbl-bundles">' . kbl_match_groups($groups, array('date' => true)) . '</div>';
        case 'keo':
            $html = '<div class="kbl-bundles kbl-returns-ratesbox">';
            foreach ($items as $m) {
                $o = $m['odds'];
                $html .= '<a class="kbl-quoterow" href="' . esc_url(kbl_match_url($m)) . '"><time class="kbl-quoterow-clock">' . esc_html(kbl_time($m['ts'])) . '<small>' . esc_html(kbl_time($m['ts'], 'd/m')) . '</small></time><div class="kbl-quoterow-opponents">'
                    . '<span>' . kbl_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 16) . esc_html($m['home']['name']) . '</span>'
                    . '<span>' . kbl_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 16) . esc_html($m['away']['name']) . '</span></div>'
                    . kbl_odds_market('1X2', $o['mw'], $m['open']['mw'], false)
                    . kbl_odds_market('Châu Á', $o['ah'], $m['open']['ah'], true)
                    . kbl_odds_market('Tài xỉu', $o['ou'], $m['open']['ou'], true)
                    . '</a>';
            }
            return $html . '</div>';
        case 'giai-dau':
            $html = '<ul class="kbl-returns-shortcuts">';
            foreach ($items as $l) {
                $html .= '<li><a href="' . esc_url(kbl_league_url($l)) . '">' . kbl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 24) . '<span><b>' . esc_html($l['name']) . '</b><small>' . esc_html($l['country'] ?? '') . '</small></span></a></li>';
            }
            return $html . '</ul>';
        case 'bxh':
            $html = '<ul class="kbl-returns-shortcuts">';
            foreach ($items as $it) {
                $l = $it['league'];
                $sub = $it['team'] ? 'Đội ' . $it['team']['name'] . ' · ' . ($l['country'] ?? '') : 'Bảng xếp hạng · ' . ($l['country'] ?? '');
                $html .= '<li><a href="' . esc_url(kbl_standings_url($l)) . '">' . kbl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 24) . '<span><b>BXH ' . esc_html($l['name']) . '</b><small>' . esc_html($sub) . '</small></span></a></li>';
            }
            return $html . '</ul>';
        case 'bai-viet':
            $html = '<ul class="kbl-returns-pieces">';
            foreach ($items as $p) {
                $cat = get_the_category($p->ID);
                $html .= '<li><a href="' . esc_url(get_permalink($p)) . '">' . (has_post_thumbnail($p) ? get_the_post_thumbnail($p, 'medium', array('loading' => 'lazy', 'alt' => get_the_title($p))) : '')
                    . '<span><b>' . esc_html(get_the_title($p)) . '</b><small>' . esc_html(($cat ? $cat[0]->name . ' · ' : '') . get_the_date('d/m/Y', $p)) . '</small></span></a></li>';
            }
            return $html . '</ul>';
    }
    return '';
}

function kbl_search_url(string $q, string $type = 'tat-ca'): string
{
    $args = array('s' => $q);
    if ($type !== 'tat-ca') {
        $args['loai'] = $type;
    }
    return add_query_arg(array_map('rawurlencode', $args), home_url('/'));
}

function kbl_search_body(string $q, string $type): string
{
    $counts = array();
    $html = '';
    $kinds = array_diff(array_keys(KBL_SEARCH_TYPES), array('tat-ca'));
    foreach ($kinds as $k) {
        $found = kbl_search_find($k, $q, $type === 'tat-ca' ? ($k === 'bai-viet' ? 4 : 5) : 0);
        $counts[$k] = $found['total'];
        if ($type === 'tat-ca' && $found['total']) {
            $more = $found['total'] > count($found['items']) ? '<a class="kbl-returns-others" href="' . esc_url(kbl_search_url($q, $k)) . '">Xem tất cả ' . $found['total'] . ' →</a>' : '';
            $html .= '<section class="kbl-tray kbl-returns"><header class="kbl-returns-heading"><h3>' . esc_html(KBL_SEARCH_TYPES[$k]) . ' <span>' . $found['total'] . '</span></h3>' . $more . '</header>' . kbl_search_render($k, $found, true) . '</section>';
        } elseif ($k === $type) {
            $html = $found['total']
                ? '<section class="kbl-tray kbl-returns kbl-so-full">' . kbl_search_render($k, $found) . '</section>'
                : '';
        }
    }
    $counts['tat-ca'] = array_sum($counts);
    $tabs = '<nav class="kbl-tabstack kbl-so-links kbl-searchtabs" aria-label="Lọc kết quả">';
    foreach (KBL_SEARCH_TYPES as $k => $label) {
        $tabs .= '<a href="' . esc_url(kbl_search_url($q, $k)) . '"' . ($k === $type ? ' aria-current="page"' : '') . '>' . esc_html($label) . ' <small>' . (int) $counts[$k] . '</small></a>';
    }
    $tabs .= '</nav>';
    if ($html === '') {
        $html = '<section class="kbl-tray">' . kbl_empty($type === 'tat-ca'
            ? 'Không tìm thấy kết quả cho “' . $q . '”. Thử tên đội không dấu (ví dụ: ha noi, man city) hoặc tên giải.'
            : 'Không có ' . mb_strtolower(KBL_SEARCH_TYPES[$type]) . ' khớp “' . $q . '”. Xem các mục khác ở thanh lọc phía trên.') . '</section>';
    }
    return $tabs . $html;
}

add_action('rest_api_init', function () {
    register_rest_route('kbl/v1', '/search', array(
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'args' => array('q' => array('type' => 'string', 'required' => true, 'maxLength' => 60)),
        'callback' => function (WP_REST_Request $request) {
            $q = trim(sanitize_text_field((string) $request['q']));
            $html = '';
            if (mb_strlen($q) >= 2) {
                foreach (array('lich' => 3, 'ket-qua' => 3, 'giai-dau' => 3, 'bai-viet' => 3) as $k => $n) {
                    $found = kbl_search_find($k, $q, $n);
                    if ($found['total']) {
                        $html .= '<div class="kbl-propose-section"><p class="kbl-propose-headtext">' . esc_html(KBL_SEARCH_TYPES[$k]) . '<a href="' . esc_url(kbl_search_url($q, $k)) . '">' . $found['total'] . ' kết quả</a></p>' . kbl_search_render($k, $found, true) . '</div>';
                    }
                }
                $html .= '<a class="kbl-propose-all" href="' . esc_url(kbl_search_url($q)) . '">' . ($html === '' ? 'Không có gợi ý, tìm toàn bộ “' . esc_html($q) . '”' : 'Xem tất cả kết quả cho “' . esc_html($q) . '”') . ' →</a>';
            }
            $response = rest_ensure_response(array('html' => $html));
            $response->header('Cache-Control', 'public, max-age=60');
            return $response;
        },
    ));
});

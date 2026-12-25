<?php
defined('ABSPATH') || exit;

const UTTS_PATH_DEFAULTS = array(
    'live' => 'ty-so-truc-tiep',
    'fixtures' => 'lich-thi-dau',
    'results' => 'ket-qua-bong-da',
    'standings' => 'bang-xep-hang',
    'leagues' => 'giai-dau',
    'odds' => 'ty-le-keo',
    'news' => 'tin-tuc',
    'match' => 'tran-dau',
    'stream' => 'xem-truc-tiep',
);

define('UTTS_PATHS', array_merge(UTTS_PATH_DEFAULTS, (array) (UTTS_SITE['paths'] ?? array())));

function utts_match_join(): string
{
    return (string) (UTTS_SITE['match_join'] ?? 'vs');
}

function utts_url_en(): bool
{
    return (UTTS_SITE['url_style'] ?? 'vi') === 'en';
}

const UTTS_LEAGUE_TABS = array(
    '' => 'Tổng quan',
    'lich-thi-dau' => 'Lịch thi đấu',
    'ket-qua' => 'Kết quả',
    'bang-xep-hang' => 'Bảng xếp hạng',
    'thong-ke' => 'Thống kê',
    'vua-pha-luoi' => 'Cầu thủ',
);

function utts_url(string $view, string $date = ''): string
{
    if ($view === 'home') {
        return home_url('/');
    }
    return home_url('/' . UTTS_PATHS[$view] . '/' . ($date !== '' ? $date . '/' : ''));
}

function utts_slug(string $text): string
{
    return trim((string) preg_replace(array('/%[0-9a-f]{2}/', '/[^a-z0-9-]+/', '/-{2,}/'), array('', '', '-'), sanitize_title($text)), '-');
}

function utts_league_slug(array $league): string
{
    if (utts_url_en() && ($league['name_en'] ?? '') !== '') {
        return sanitize_title(trim($league['name_en'] . ' ' . ($league['country'] ?? '')));
    }
    return $league['slug'] ?? UTTS::FEATURED[(int) $league['id']][1] ?? (utts_slug((string) ($league['name'] ?? '')) ?: 'giai');
}

function utts_league_slugs(): array
{
    static $map = null;
    if ($map !== null) {
        return $map;
    }
    $map = get_transient('utts_league_slugs');
    if (is_array($map) && $map) {
        return $map;
    }
    $catalog = utts_catalog();
    $map = array();
    if (!$catalog) {
        return $map;
    }
    $by = array();
    foreach ($catalog as $id => $l) {
        $by[utts_league_slug($l)][] = $id;
    }
    $taken = array();
    foreach (utts_url_en() ? array() : UTTS::FEATURED as $id => [, $slug]) {
        $taken[$slug] = true;
    }
    foreach ($by as $slug => $ids) {
        foreach ($ids as $id) {
            if (utts_url_en() && !isset($taken[$slug])) {
                $taken[$slug] = true;
                $map[$id] = $slug;
                continue;
            }
            if (!utts_url_en() && isset(UTTS::FEATURED[$id])) {
                $map[$id] = UTTS::FEATURED[$id][1];
                continue;
            }
            $s = count($ids) > 1 || isset($taken[$slug]) ? $slug . '-' . (utts_slug($catalog[$id]['country_vi']) ?: 'quoc-te') : $slug;
            if (isset($taken[$s])) {
                $s .= '-' . $id;
            }
            $taken[$s] = true;
            $map[$id] = $s;
        }
    }
    set_transient('utts_league_slugs', $map, 12 * HOUR_IN_SECONDS);
    return $map;
}

function utts_league_by_slug(string $slug): int
{
    static $flip = null;
    $flip ??= array_flip(utts_league_slugs());
    return (int) ($flip[$slug] ?? 0);
}

function utts_league_url(array $league, string $tab = ''): string
{
    $slug = utts_league_slugs()[(int) $league['id']] ?? utts_league_slug($league);
    return home_url('/' . UTTS_PATHS['leagues'] . '/' . $slug . '/' . ($tab !== '' ? '#' . $tab : ''));
}

function utts_standings_url(array $league): string
{
    if ((int) $league['id'] === UTTS::DEFAULT_STANDINGS) {
        return utts_url('standings');
    }
    return home_url('/' . UTTS_PATHS['standings'] . '/' . (utts_league_slugs()[(int) $league['id']] ?? utts_league_slug($league)) . '/');
}

function utts_match_slug(array $m): string
{
    if (utts_url_en()) {
        return sanitize_title($m['home']['name'] . '-' . utts_match_join() . '-' . $m['away']['name']);
    }
    return trim((utts_slug($m['home']['name']) ?: 'doi') . '-' . utts_match_join() . '-' . (utts_slug($m['away']['name']) ?: 'doi'), '-');
}

function utts_match_url(array $m): string
{
    UTTS_API::remember((int) $m['id'], (int) $m['league']);
    $slug = utts_match_slug($m) . '-' . $m['id'];
    return home_url('/' . UTTS_PATHS['match'] . '/' . $slug . '/');
}

function utts_weekday(DateTimeImmutable $d): string
{
    return array('CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7')[(int) $d->format('w')];
}

function utts_day_nav(string $view, string $current, int $from, int $to, int $default): string
{
    $tz = new DateTimeZone(UTTS_TZ);
    $today = new DateTimeImmutable('today', $tz);
    $html = '<nav class="utts-dates" aria-label="Chọn ngày" data-day-nav="' . esc_attr($view) . '" data-default="' . esc_attr($today->modify($default . ' days')->format('Y-m-d')) . '">'
        . '<div class="utts-dates-dates" style="--utts-n:' . ($to - $from + 1) . '">';
    for ($i = $from; $i <= $to; $i++) {
        $d = $today->modify($i . ' days');
        $ymd = $d->format('Y-m-d');
        $label = match ($i) {
            0 => 'Hôm nay',
            -1 => 'Hôm qua',
            1 => 'Ngày mai',
            default => utts_weekday($d),
        };
        $html .= sprintf(
            '<button type="button" class="utts-dates-item%s" data-day="%s" aria-pressed="%s"><span>%s</span><b>%s</b></button>',
            $ymd === $current ? ' utts-at-active' : '',
            esc_attr($ymd),
            $ymd === $current ? 'true' : 'false',
            esc_html($label),
            esc_html($d->format('d/m'))
        );
    }
    return $html . '</div></nav>';
}

function utts_day_title(string $view, string $date, string $default): string
{
    if ($view === 'odds') {
        return 'Tỷ lệ kèo bóng đá ' . ($date === $default ? 'hôm nay ' : '') . utts_date_label($date);
    }
    $fixtures = $view === 'fixtures';
    return ($fixtures ? 'Lịch thi đấu bóng đá ' : 'Kết quả bóng đá ') . ($date === $default ? ($fixtures ? 'hôm nay' : 'hôm qua') . ' ' : '') . utts_date_label($date);
}

function utts_odds_market(string $label, array $values, array $open, bool $line, string $since = 'Mở cửa'): string
{
    $html = '<div class="utts-ratesrow-bazaar"><span class="utts-ratesrow-lettering">' . esc_html($label) . '</span>';
    $line_moved = $line && isset($values[0], $open[0]) && (float) $values[0] !== (float) $open[0];
    foreach (array(0, 1, 2) as $i) {
        $v = $values[$i] ?? null;
        $was = $open[$i] ?? null;
        $class = $line && $i === 0 ? array('utts-at-line') : array();
        $dir = '';
        $comparable = $v !== null && $v !== '' && $was !== null && $was !== '' && ($line_moved ? $i === 0 : !($line && $i === 0));
        if ($comparable && (float) $v !== (float) $was) {
            $dir = (float) $v > (float) $was ? 'up' : 'down';
            $class[] = 'utts-at-' . $dir;
        }
        $html .= sprintf(
            '<span%s%s>%s%s</span>',
            $class ? ' class="' . implode(' ', $class) . '"' : '',
            $dir ? ' title="' . esc_attr($since . ': ' . $was) . '"' : '',
            esc_html($v === null || $v === '' ? '—' : (string) $v),
            $dir ? '<i class="utts-relocate" aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . ' từ ' . esc_attr((string) $was) . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : ''
        );
    }
    return $html . '</div>';
}

function utts_odds_card(string $date, bool $rest = false): string
{
    $board = apply_filters('utts_odds_board', null, $date, $rest);
    if ($board !== null) {
        return (string) $board;
    }
    $odds = utts_odds(str_replace('-', '', $date));
    if ($rest) {
        $html = '';
    } else {
        $html = '<section class="utts-slab" data-day-card="' . esc_attr($date) . '">';
        if (is_wp_error($odds)) {
            return $html . utts_empty($odds->get_error_message()) . '</section>';
        }
        if (!$odds['groups']) {
            return $html . utts_empty('Chưa có tỷ lệ cho ngày này.') . '</section>';
        }
        $html .= '<div class="utts-slab-core utts-clusters"><div class="utts-oddstop" aria-hidden="true"><span>Giờ</span><span>Trận đấu</span><span class="utts-oddstop-bazaar"><b>1X2</b><i>1</i><i>X</i><i>2</i></span><span class="utts-oddstop-bazaar"><b>Châu Á</b><i>Kèo</i><i>Chủ</i><i>Khách</i></span><span class="utts-oddstop-bazaar"><b>Tài xỉu</b><i>Kèo</i><i>Tài</i><i>Xỉu</i></span></div>';
    }
    if (is_wp_error($odds)) {
        return $html;
    }
    $rows = $more_rows = $more_groups = 0;
    foreach ($odds['groups'] as $g) {
        $n = count($g['matches']);
        $first = $rows < UTTS_FIRST_ROWS;
        $rows += $n;
        if ($first === $rest) {
            $more_rows += $n;
            $more_groups++;
            continue;
        }
        $html .= '<section class="utts-set">' . utts_league_head($g['league'], utts_group_count($n));
        foreach ($g['matches'] as $m) {
            $o = $m['odds'];
            $html .= '<div class="utts-ratesrow"><time class="utts-ratesrow-when' . (empty($m['live']) ? '' : ' utts-at-live') . '">' . esc_html(utts_time($m['ts'])) . (empty($m['live']) ? '' : '<small>Live</small>') . '</time><div class="utts-ratesrow-pairs">'
                . '<span>' . utts_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 16) . esc_html($m['home']['name']) . '</span>'
                . '<span>' . utts_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 16) . esc_html($m['away']['name']) . '</span></div>'
                . utts_odds_market('1X2', $o['mw'], $m['open']['mw'], false)
                . utts_odds_market('Châu Á', $o['ah'], $m['open']['ah'], true)
                . utts_odds_market('Tài xỉu', $o['ou'], $m['open']['ou'], true)
                . '</div>';
        }
        $html .= '</section>';
    }
    if ($rest) {
        return $html;
    }
    if ($more_rows) {
        $url = add_query_arg(array('v' => 'odds', 'd' => $date, 'p' => 'rest'), rest_url('utts/v1/day'));
        $html .= '<div class="utts-expand"><button type="button" class="utts-expand-press" data-more-btn data-more-url="' . esc_url($url) . '">Xem thêm <b>' . $more_rows . '</b> trận · ' . $more_groups . ' giải'
            . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></div>';
    }
    return $html . '</div></section>';
}

function utts_day_card(string $view, string $date): string
{
    $feed = utts_match_feed('fixtures/' . str_replace('-', '', $date) . '.json');
    $live = $date === utts_today() || $date === utts_today('Y-m-d', -1);
    $html = '<section class="utts-slab" data-day-card="' . esc_attr($date) . '"' . ($live ? ' data-live-date="' . esc_attr(str_replace('-', '', $date)) . '"' : '') . ' data-filterable>';
    if (is_wp_error($feed)) {
        return $html . utts_empty($feed->get_error_message()) . '</section>';
    }
    $results = $view === 'results';
    $matches = $results ? array_values(array_filter($feed['matches'], fn ($m) => in_array(utts_state($m), array('done', 'off', 'live', 'ht'), true))) : $feed['matches'];
    return $html . utts_filters(utts_count_states($matches))
        . '<div class="utts-slab-core utts-clusters">' . utts_match_groups(utts_group_by_league($matches, $feed['leagues']), array('view' => $view, 'empty' => $results ? 'Chưa có kết quả cho ngày này.' : 'Không có trận đấu trong ngày này.')) . '</div></section>';
}

function utts_date_label(string $ymd): string
{
    $d = new DateTimeImmutable($ymd, new DateTimeZone(UTTS_TZ));
    $names = array('Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy');
    return $names[(int) $d->format('w')] . ', ' . $d->format('d/m/Y');
}

function utts_league_head(array $league, string $after = ''): string
{
    $name = esc_html($league['name']);
    $title = '<a href="' . esc_url(utts_league_url($league)) . '">' . $name . '</a>';
    $country = $league['country_vi'] && $league['country'] !== 'World'
        ? '<span class="utts-blocktop-state">' . utts_img('flags', $league['flag'], 'Cờ ' . $league['country_vi'], 18) . esc_html($league['country_vi']) . '</span>'
        : '';
    return '<header class="utts-blocktop">' . utts_img('leagues', $league['logo'], 'Logo ' . $league['name'], 24) . '<h3 class="utts-blocktop-caption">' . $title . '</h3>' . $country . $after . '</header>';
}

function utts_group_count(int $n): string
{
    return '<span class="utts-blocktop-tallynum">' . $n . '</span>';
}

const UTTS_FIRST_ROWS = 16;

function utts_list_more(array $chunks): string
{
    $head = $rest = '';
    $rows = $more_rows = $more_groups = 0;
    foreach ($chunks as [$html, $n]) {
        if ($rows < UTTS_FIRST_ROWS) {
            $head .= $html;
            $rows += $n;
        } else {
            $rest .= $html;
            $more_rows += $n;
            $more_groups++;
        }
    }
    if ($rest === '') {
        return $head;
    }
    return $head . '<template data-more>' . $rest . '</template>'
        . '<div class="utts-expand"><button type="button" class="utts-expand-press" data-more-btn>Xem thêm <b>' . $more_rows . '</b> trận · ' . $more_groups . ' giải'
        . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></div>';
}

function utts_match_groups(array $groups, array $opts = array()): string
{
    if (!$groups) {
        return utts_empty($opts['empty'] ?? 'Không có trận đấu.');
    }
    $chunks = array();
    foreach ($groups as $g) {
        $chunks[] = array(
            '<section class="utts-set" data-group>'
            . utts_league_head($g['league'], (string) apply_filters('utts_group_head_after', utts_group_count(count($g['matches'])), $g['matches'], $opts))
            . '<div class="utts-set-roster">'
            . implode('', array_map(fn ($m) => utts_match_html($m, $opts), $g['matches']))
            . '</div></section>',
            count($g['matches']),
        );
    }
    return utts_list_more($chunks);
}

function utts_filters(array $count): string
{
    $chips = array('all' => 'Tất cả', 'live' => 'Đang đá', 'ns' => 'Sắp đá', 'done' => 'Kết thúc', 'hot' => 'Nổi bật');
    $html = '<div class="utts-finder" role="toolbar" aria-label="Lọc trận">';
    foreach ($chips as $key => $label) {
        $n = (int) ($count[$key] ?? 0);
        $html .= sprintf(
            '<button type="button" class="utts-oval%s" data-filter="%s" aria-pressed="%s"%s>%s<span data-count="%2$s">%d</span></button>',
            $key === 'all' ? ' utts-at-active' : '',
            esc_attr($key),
            $key === 'all' ? 'true' : 'false',
            $n === 0 ? ' disabled' : '',
            esc_html($label),
            $n
        );
    }
    return $html . '</div>';
}

function utts_table(array $rows, array $opts = array()): string
{
    if (!$rows) {
        return utts_empty('Chưa có bảng xếp hạng.');
    }
    $compact = !empty($opts['compact']);
    $highlight = array_map('intval', $opts['highlight'] ?? array());
    $limit = (int) ($opts['limit'] ?? 0);
    $rows = $limit ? array_slice($rows, 0, $limit) : $rows;
    $head = $compact
        ? '<tr><th>#</th><th class="utts-at-team">Đội</th><th>Tr</th><th>HS</th><th>Đ</th></tr>'
        : '<tr><th>#</th><th class="utts-at-team">Đội</th><th>Tr</th><th>T</th><th>H</th><th>B</th><th class="utts-at-wide">BT</th><th class="utts-at-wide">BB</th><th>HS</th><th>Đ</th><th class="utts-at-form">Phong độ</th></tr>';
    $body = '';
    foreach ($rows as $r) {
        [$zone, $label] = $r['zone'] ?? array('', '');
        $team = '<td class="utts-at-team">' . utts_img('teams', $r['team']['logo'], 'Logo ' . $r['team']['name'], 20) . '<span>' . esc_html($r['team']['name']) . '</span></td>';
        $gd = (int) $r['gd'];
        $cells = $compact
            ? sprintf('<td>%d</td><td>%s</td><td><b>%d</b></td>', $r['pl'], ($gd > 0 ? '+' : '') . $gd, $r['pts'])
            : sprintf(
                '<td>%d</td><td>%d</td><td>%d</td><td>%d</td><td class="utts-at-wide">%d</td><td class="utts-at-wide">%d</td><td>%s</td><td><b>%d</b></td><td class="utts-at-form">%s</td>',
                $r['pl'], $r['w'], $r['d'], $r['l'], $r['gf'], $r['ga'], ($gd > 0 ? '+' : '') . $gd, $r['pts'], utts_form((string) $r['form'])
            );
        $body .= sprintf(
            '<tr class="%s"><td><span class="utts-placing%s">%d</span></td>%s%s</tr>',
            in_array((int) $r['team']['id'], $highlight, true) ? 'utts-at-highlight' : '',
            $zone ? ' utts-zone-' . esc_attr($zone) . ($label ? '" title="' . esc_attr($label) : '') : '',
            $r['rk'],
            $team,
            $cells
        );
    }
    $html = '<div class="utts-chart-envelope"><table class="utts-chart' . ($compact ? ' utts-chart utts-at-compact' : '') . '"><thead>' . $head . '</thead><tbody>' . $body . '</tbody></table></div>';
    return $html;
}

function utts_form(string $form): string
{
    $map = array('W' => array('w', 'T'), 'D' => array('d', 'H'), 'L' => array('l', 'B'));
    $html = '<span class="utts-formbox">';
    foreach (str_split(substr(strtoupper($form), -5)) as $c) {
        if (isset($map[$c])) {
            $html .= '<i class="utts-at-' . $map[$c][0] . '">' . $map[$c][1] . '</i>';
        }
    }
    return $html . '</span>';
}

function utts_tables(array $groups, array $opts = array()): string
{
    if (!$groups) {
        return utts_empty('Chưa có bảng xếp hạng.');
    }
    $html = '';
    foreach ($groups as $g) {
        $html .= count($groups) > 1 && $g['name'] ? '<h3 class="utts-undertitle">' . esc_html($g['name']) . '</h3>' : '';
        $html .= utts_table($g['rows'], $opts);
    }
    return $html;
}

function utts_empty(string $text): string
{
    return '<div class="utts-voidbox"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5v.5"/></svg><p>' . esc_html($text) . '</p></div>';
}

function utts_breadcrumbs(array $items): string
{
    $items = array_merge(array(array('Trang chủ', home_url('/'))), $items);
    $html = '<nav class="utts-breadcrumb" aria-label="Breadcrumb"><ol>';
    $ld = array();
    foreach ($items as $i => $item) {
        $last = $i === count($items) - 1;
        $html .= '<li>' . (!$last && !empty($item[1]) ? '<a href="' . esc_url($item[1]) . '">' . esc_html($item[0]) . '</a>' : '<span aria-current="page">' . esc_html($item[0]) . '</span>') . '</li>';
        $ld[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0]) + (!empty($item[1]) ? array('item' => $item[1]) : array());
    }
    utts_jsonld(array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $ld));
    return $html . '</ol></nav>';
}

function utts_crumb_name(?int $post_id = null): string
{
    $post_id = $post_id ?: get_the_ID();
    $kw = trim(explode(',', (string) get_post_meta($post_id, 'rank_math_focus_keyword', true))[0]);
    return $kw !== '' ? mb_strtoupper(mb_substr($kw, 0, 1)) . mb_substr($kw, 1) : get_the_title($post_id);
}

function utts_jsonld(?array $data = null): array
{
    static $queue = array();
    if ($data !== null) {
        $queue[] = $data;
    }
    return $queue;
}

function utts_strip_brand(string $title): string
{
    $brand = '(?:' . preg_quote(get_bloginfo('name'), '~') . '|' . preg_quote('Nhà Cái Uy Tín 360', '~') . ')';
    return trim((string) preg_replace(array('~\s*[|·–—-]\s*' . $brand . '\s*$~iu', '~^' . $brand . '\s*[|·–—-]\s*~iu'), '', $title));
}

function utts_page_top(array $crumbs, string $title, string $lead = '', string $attr = ''): string
{
    $lead = trim(wp_strip_all_tags($lead));
    return '<header class="utts-pageintro">' . utts_breadcrumbs($crumbs)
        . '<h2' . $attr . '>' . esc_html(utts_strip_brand($title)) . '</h2>'
        . ($lead !== '' ? '<p>' . esc_html(wp_trim_words($lead, 36, '…')) . '</p>' : '')
        . '</header>';
}

function utts_post_lead(): string
{
    return has_excerpt() ? (string) get_the_excerpt() : utts_post_seo('desc');
}

function utts_h1(): string
{
    $title = utts_strip_brand(html_entity_decode(wp_get_document_title(), ENT_QUOTES, 'UTF-8'));
    return $title !== '' ? $title : get_bloginfo('name');
}

function utts_card(string $title, string $body, string $more_url = '', string $more = 'Xem tất cả', string $class = ''): string
{
    return '<section class="utts-slab' . ($class ? ' ' . esc_attr($class) : '') . '"><header class="utts-slab-lintel"><h2>' . esc_html($title) . '</h2>'
        . ($more_url ? '<a href="' . esc_url($more_url) . '">' . esc_html($more) . ' <span aria-hidden="true">→</span></a>' : '')
        . '</header><div class="utts-slab-core">' . $body . '</div></section>';
}

function utts_match_list(array $matches, string $empty): string
{
    return $matches
        ? '<div class="utts-set-roster">' . implode('', array_map(fn ($m) => utts_match_html($m, array('date' => true)), $matches)) . '</div>'
        : utts_empty($empty);
}

const UTTS_ROUND_MAX = 120;
const UTTS_ROUND_PART = 60;

function utts_round_dates(array $matches): string
{
    $days = array_unique(array(utts_time($matches[0]['ts'], 'd/m'), utts_time(end($matches)['ts'], 'd/m')));
    return implode(' – ', $days);
}

function utts_round_block(array $season, int $league_id, string $kind, ?int $pick = null): string
{
    $schedule = $kind === 'lich-thi-dau';
    $by_round = $labels = array();
    $next = $last = null;
    $sizes = array_count_values(array_column($season['fixtures'], 'round'));
    $seen = array();
    foreach ($season['fixtures'] as $m) {
        $round = $m['round'];
        $key = $round;
        if ($sizes[$round] > UTTS_ROUND_MAX) {
            $seen[$round] = ($seen[$round] ?? -1) + 1;
            $key = $round . '#' . intdiv($seen[$round], UTTS_ROUND_PART);
        }
        $by_round[$key][] = $m;
        $labels[$key] = $round;
        $state = utts_state($m);
        if ($next === null && in_array($state, array('ns', 'live', 'ht'), true)) {
            $next = $key;
        }
        if ($state === 'done') {
            $last = $key;
        }
    }
    $names = array();
    foreach (array_unique(array_merge($season['rounds'], array_values($labels))) as $round) {
        array_push($names, ...array_map('strval', array_keys($labels, $round, true)));
    }
    if (!$names) {
        return '<section class="utts-slab"><header class="utts-slab-lintel"><h2>' . esc_html(UTTS_LEAGUE_TABS[$kind]) . '</h2></header><div class="utts-slab-core">' . utts_empty('Chưa có trận đấu.') . '</div></section>';
    }
    $default = $schedule ? ($next ?? end($names)) : ($last ?? $names[0]);
    $index = $pick !== null && isset($names[$pick]) ? $pick : (int) array_search($default, $names, true);
    $options = '';
    foreach ($names as $i => $name) {
        $options .= '<option value="' . $i . '"' . selected($i, $index, false) . '>' . esc_html(utts_round($labels[$name]) . ($labels[$name] === $name ? '' : ' · ' . utts_round_dates($by_round[$name]))) . '</option>';
    }
    $arrow = fn (int $i, string $label, string $glyph) => isset($names[$i])
        ? '<button type="button" class="utts-stepbox-press" data-round-go="' . $i . '" aria-label="' . $label . '">' . $glyph . '</button>'
        : '<span class="utts-stepbox-press" aria-disabled="true">' . $glyph . '</span>';
    $id = 'utts-round-' . $kind;
    $pager = '<div class="utts-stepbox">' . $arrow($index - 1, 'Vòng trước', '‹')
        . '<label class="screen-reader-text" for="' . $id . '">Chọn vòng</label><select id="' . $id . '" name="vong" data-round-pick>' . $options . '</select>'
        . $arrow($index + 1, 'Vòng sau', '›') . '</div>';
    $matches = $by_round[$names[$index]] ?? array();
    $body = $pick === null && ($schedule ? $next === null : $last === null)
        ? utts_empty($schedule ? 'Chưa có lịch thi đấu mới — chọn vòng ở trên để xem lại.' : 'Chưa có kết quả.')
        : utts_match_list($schedule ? $matches : array_reverse($matches), 'Không có trận đấu.');
    return '<section class="utts-slab" data-round="' . esc_attr($kind) . '" data-lg="' . $league_id . '" data-mua="' . (int) $season['season'] . '">'
        . '<header class="utts-slab-lintel"><h2>' . esc_html(UTTS_LEAGUE_TABS[$kind]) . '</h2>' . $pager . '</header>'
        . '<div class="utts-slab-core">' . $body . '</div></section>';
}

function utts_icon(string $name): string
{
    $paths = array(
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'moon' => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-4 4.5-6 8-6s6.5 2 8 6"/>',
        'ball' => '<circle cx="12" cy="12" r="9"/><path d="m12 7 4 3-1.5 4.5h-5L8 10z"/><path d="M12 7V3.5M16 10l3.5-1.5M14.5 14.5l2 3.5M9.5 14.5l-2 3.5M8 10 4.5 8.5"/>',
        'trophy' => '<path d="M8 4h8v5a4 4 0 0 1-8 0zM5 5h3v2a3 3 0 0 1-3-2ZM19 5h-3v2a3 3 0 0 0 3-2ZM12 13v4M8 20h8M9 17h6"/>',
        'calendar' => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M9 3v4M15 3v4"/>',
        'chart' => '<path d="M5 20V10M12 20V4M19 20v-7"/>',
        'live' => '<circle cx="12" cy="12" r="3"/><path d="M7.8 7.8a6 6 0 0 0 0 8.4M16.2 7.8a6 6 0 0 1 0 8.4M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/>',
        'play' => '<rect x="3" y="5" width="18" height="13" rx="3"/><path d="m10.5 9 4 2.5-4 2.5z"/><path d="M8 21h8"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="m8 12.5 2.8 2.8L16.5 9.5"/>',
        'odds' => '<path d="M4 19h16"/><path d="m5 15 4-5 3.5 3L19 6"/><path d="M15 6h4v4"/>',
        'news' => '<rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'login' => '<path d="M14 4h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-4"/><path d="M10 16l4-4-4-4M14 12H4"/>',
        'up' => '<path d="m6 15 6-6 6 6"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        'info' => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/>',
    ) + (UTTS_SITE['svg'] ?? array());
    return '<svg class="utts-tinyicon" viewBox="0 0 24 24" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

<?php
defined('ABSPATH') || exit;

const BZCL_PATH_DEFAULTS = array(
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

define('BZCL_PATHS', array_merge(BZCL_PATH_DEFAULTS, (array) (BZCL_SITE['paths'] ?? array())));

function bzcl_match_join(): string
{
    return (string) (BZCL_SITE['match_join'] ?? 'vs');
}

function bzcl_url_en(): bool
{
    return (BZCL_SITE['url_style'] ?? 'vi') === 'en';
}

const BZCL_LEAGUE_TABS = array(
    '' => 'Tổng quan',
    'lich-thi-dau' => 'Lịch thi đấu',
    'ket-qua' => 'Kết quả',
    'bang-xep-hang' => 'Bảng xếp hạng',
    'thong-ke' => 'Thống kê',
    'vua-pha-luoi' => 'Cầu thủ',
);

function bzcl_url(string $view, string $date = ''): string
{
    if ($view === 'home') {
        return home_url('/');
    }
    return home_url('/' . BZCL_PATHS[$view] . '/' . ($date !== '' ? $date . '/' : ''));
}

function bzcl_slug(string $text): string
{
    return trim((string) preg_replace(array('/%[0-9a-f]{2}/', '/[^a-z0-9-]+/', '/-{2,}/'), array('', '', '-'), sanitize_title($text)), '-');
}

function bzcl_league_slug(array $league): string
{
    if (bzcl_url_en() && ($league['name_en'] ?? '') !== '') {
        return sanitize_title(trim($league['name_en'] . ' ' . ($league['country'] ?? '')));
    }
    return $league['slug'] ?? BZCL::FEATURED[(int) $league['id']][1] ?? (bzcl_slug((string) ($league['name'] ?? '')) ?: 'giai');
}

function bzcl_league_slugs(): array
{
    static $map = null;
    if ($map !== null) {
        return $map;
    }
    $map = get_transient('bzcl_league_slugs');
    if (is_array($map) && $map) {
        return $map;
    }
    $catalog = bzcl_catalog();
    $map = array();
    if (!$catalog) {
        return $map;
    }
    $by = array();
    foreach ($catalog as $id => $l) {
        $by[bzcl_league_slug($l)][] = $id;
    }
    $taken = array();
    foreach (bzcl_url_en() ? array() : BZCL::FEATURED as $id => [, $slug]) {
        $taken[$slug] = true;
    }
    foreach ($by as $slug => $ids) {
        foreach ($ids as $id) {
            if (bzcl_url_en() && !isset($taken[$slug])) {
                $taken[$slug] = true;
                $map[$id] = $slug;
                continue;
            }
            if (!bzcl_url_en() && isset(BZCL::FEATURED[$id])) {
                $map[$id] = BZCL::FEATURED[$id][1];
                continue;
            }
            $s = count($ids) > 1 || isset($taken[$slug]) ? $slug . '-' . (bzcl_slug($catalog[$id]['country_vi']) ?: 'quoc-te') : $slug;
            if (isset($taken[$s])) {
                $s .= '-' . $id;
            }
            $taken[$s] = true;
            $map[$id] = $s;
        }
    }
    set_transient('bzcl_league_slugs', $map, 12 * HOUR_IN_SECONDS);
    return $map;
}

function bzcl_league_by_slug(string $slug): int
{
    static $flip = null;
    $flip ??= array_flip(bzcl_league_slugs());
    return (int) ($flip[$slug] ?? 0);
}

function bzcl_league_url(array $league, string $tab = ''): string
{
    $slug = bzcl_league_slugs()[(int) $league['id']] ?? bzcl_league_slug($league);
    return home_url('/' . BZCL_PATHS['leagues'] . '/' . $slug . '/' . ($tab !== '' ? '#' . $tab : ''));
}

function bzcl_standings_url(array $league): string
{
    if ((int) $league['id'] === BZCL::DEFAULT_STANDINGS) {
        return bzcl_url('standings');
    }
    return home_url('/' . BZCL_PATHS['standings'] . '/' . (bzcl_league_slugs()[(int) $league['id']] ?? bzcl_league_slug($league)) . '/');
}

function bzcl_match_slug(array $m): string
{
    if (bzcl_url_en()) {
        return sanitize_title($m['home']['name'] . '-' . bzcl_match_join() . '-' . $m['away']['name']);
    }
    return trim((bzcl_slug($m['home']['name']) ?: 'doi') . '-' . bzcl_match_join() . '-' . (bzcl_slug($m['away']['name']) ?: 'doi'), '-');
}

function bzcl_match_url(array $m): string
{
    BZCL_API::remember((int) $m['id'], (int) $m['league']);
    $slug = bzcl_match_slug($m) . '-' . $m['id'];
    return home_url('/' . BZCL_PATHS['match'] . '/' . $slug . '/');
}

function bzcl_weekday(DateTimeImmutable $d): string
{
    return array('CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7')[(int) $d->format('w')];
}

function bzcl_day_nav(string $view, string $current, int $from, int $to, int $default): string
{
    $tz = new DateTimeZone(BZCL_TZ);
    $today = new DateTimeImmutable('today', $tz);
    $html = '<nav class="bzcl-dates" aria-label="Chọn ngày" data-day-nav="' . esc_attr($view) . '" data-default="' . esc_attr($today->modify($default . ' days')->format('Y-m-d')) . '">'
        . '<div class="bzcl-dates-dates" style="--bzcl-n:' . ($to - $from + 1) . '">';
    for ($i = $from; $i <= $to; $i++) {
        $d = $today->modify($i . ' days');
        $ymd = $d->format('Y-m-d');
        $label = match ($i) {
            0 => 'Hôm nay',
            -1 => 'Hôm qua',
            1 => 'Ngày mai',
            default => bzcl_weekday($d),
        };
        $html .= sprintf(
            '<button type="button" class="bzcl-dates-item%s" data-day="%s" aria-pressed="%s"><span>%s</span><b>%s</b></button>',
            $ymd === $current ? ' bzcl-be-active' : '',
            esc_attr($ymd),
            $ymd === $current ? 'true' : 'false',
            esc_html($label),
            esc_html($d->format('d/m'))
        );
    }
    return $html . '</div></nav>';
}

function bzcl_day_title(string $view, string $date, string $default): string
{
    if ($view === 'odds') {
        return 'Tỷ lệ kèo bóng đá ' . ($date === $default ? 'hôm nay ' : '') . bzcl_date_label($date);
    }
    $fixtures = $view === 'fixtures';
    return ($fixtures ? 'Lịch thi đấu bóng đá ' : 'Kết quả bóng đá ') . ($date === $default ? ($fixtures ? 'hôm nay' : 'hôm qua') . ' ' : '') . bzcl_date_label($date);
}

function bzcl_odds_market(string $label, array $values, array $open, bool $line, string $since = 'Mở cửa'): string
{
    $html = '<div class="bzcl-oddsrow-valuations"><span class="bzcl-oddsrow-tagtext">' . esc_html($label) . '</span>';
    $line_moved = $line && isset($values[0], $open[0]) && (float) $values[0] !== (float) $open[0];
    foreach (array(0, 1, 2) as $i) {
        $v = $values[$i] ?? null;
        $was = $open[$i] ?? null;
        $class = $line && $i === 0 ? array('bzcl-be-line') : array();
        $dir = '';
        $comparable = $v !== null && $v !== '' && $was !== null && $was !== '' && ($line_moved ? $i === 0 : !($line && $i === 0));
        if ($comparable && (float) $v !== (float) $was) {
            $dir = (float) $v > (float) $was ? 'up' : 'down';
            $class[] = 'bzcl-be-' . $dir;
        }
        $html .= sprintf(
            '<span%s%s>%s%s</span>',
            $class ? ' class="' . implode(' ', $class) . '"' : '',
            $dir ? ' title="' . esc_attr($since . ': ' . $was) . '"' : '',
            esc_html($v === null || $v === '' ? '—' : (string) $v),
            $dir ? '<i class="bzcl-motion" aria-label="' . ($dir === 'up' ? 'Tăng' : 'Giảm') . ' từ ' . esc_attr((string) $was) . '">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : ''
        );
    }
    return $html . '</div>';
}

function bzcl_odds_card(string $date, bool $rest = false): string
{
    $board = apply_filters('bzcl_odds_board', null, $date, $rest);
    if ($board !== null) {
        return (string) $board;
    }
    $odds = bzcl_odds(str_replace('-', '', $date));
    if ($rest) {
        $html = '';
    } else {
        $html = '<section class="bzcl-shelf" data-day-card="' . esc_attr($date) . '">';
        if (is_wp_error($odds)) {
            return $html . bzcl_empty($odds->get_error_message()) . '</section>';
        }
        if (!$odds['groups']) {
            return $html . bzcl_empty('Chưa có tỷ lệ cho ngày này.') . '</section>';
        }
        $html .= '<div class="bzcl-shelf-middle bzcl-sets"><div class="bzcl-oddstop" aria-hidden="true"><span>Giờ</span><span>Trận đấu</span><span class="bzcl-oddstop-valuations"><b>1X2</b><i>1</i><i>X</i><i>2</i></span><span class="bzcl-oddstop-valuations"><b>Châu Á</b><i>Kèo</i><i>Chủ</i><i>Khách</i></span><span class="bzcl-oddstop-valuations"><b>Tài xỉu</b><i>Kèo</i><i>Tài</i><i>Xỉu</i></span></div>';
    }
    if (is_wp_error($odds)) {
        return $html;
    }
    $rows = $more_rows = $more_groups = 0;
    foreach ($odds['groups'] as $g) {
        $n = count($g['matches']);
        $first = $rows < BZCL_FIRST_ROWS;
        $rows += $n;
        if ($first === $rest) {
            $more_rows += $n;
            $more_groups++;
            continue;
        }
        $html .= '<section class="bzcl-set">' . bzcl_league_head($g['league'], bzcl_group_count($n));
        foreach ($g['matches'] as $m) {
            $o = $m['odds'];
            $html .= '<div class="bzcl-oddsrow"><time class="bzcl-oddsrow-hourmark' . (empty($m['live']) ? '' : ' bzcl-be-live') . '">' . esc_html(bzcl_time($m['ts'])) . (empty($m['live']) ? '' : '<small>Live</small>') . '</time><div class="bzcl-oddsrow-squads">'
                . '<span>' . bzcl_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 16) . esc_html($m['home']['name']) . '</span>'
                . '<span>' . bzcl_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 16) . esc_html($m['away']['name']) . '</span></div>'
                . bzcl_odds_market('1X2', $o['mw'], $m['open']['mw'], false)
                . bzcl_odds_market('Châu Á', $o['ah'], $m['open']['ah'], true)
                . bzcl_odds_market('Tài xỉu', $o['ou'], $m['open']['ou'], true)
                . '</div>';
        }
        $html .= '</section>';
    }
    if ($rest) {
        return $html;
    }
    if ($more_rows) {
        $url = add_query_arg(array('v' => 'odds', 'd' => $date, 'p' => 'rest'), rest_url('bzcl/v1/day'));
        $html .= '<div class="bzcl-further"><button type="button" class="bzcl-further-action" data-more-btn data-more-url="' . esc_url($url) . '">Xem thêm <b>' . $more_rows . '</b> trận · ' . $more_groups . ' giải'
            . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></div>';
    }
    return $html . '</div></section>';
}

function bzcl_day_card(string $view, string $date): string
{
    $feed = bzcl_match_feed('fixtures/' . str_replace('-', '', $date) . '.json');
    $live = $date === bzcl_today() || $date === bzcl_today('Y-m-d', -1);
    $html = '<section class="bzcl-shelf" data-day-card="' . esc_attr($date) . '"' . ($live ? ' data-live-date="' . esc_attr(str_replace('-', '', $date)) . '"' : '') . ' data-filterable>';
    if (is_wp_error($feed)) {
        return $html . bzcl_empty($feed->get_error_message()) . '</section>';
    }
    $results = $view === 'results';
    $matches = $results ? array_values(array_filter($feed['matches'], fn ($m) => in_array(bzcl_state($m), array('done', 'off', 'live', 'ht'), true))) : $feed['matches'];
    return $html . bzcl_filters(bzcl_count_states($matches))
        . '<div class="bzcl-shelf-middle bzcl-sets">' . bzcl_match_groups(bzcl_group_by_league($matches, $feed['leagues']), array('view' => $view, 'empty' => $results ? 'Chưa có kết quả cho ngày này.' : 'Không có trận đấu trong ngày này.')) . '</div></section>';
}

function bzcl_date_label(string $ymd): string
{
    $d = new DateTimeImmutable($ymd, new DateTimeZone(BZCL_TZ));
    $names = array('Chủ nhật', 'Thứ hai', 'Thứ ba', 'Thứ tư', 'Thứ năm', 'Thứ sáu', 'Thứ bảy');
    return $names[(int) $d->format('w')] . ', ' . $d->format('d/m/Y');
}

function bzcl_league_head(array $league, string $after = ''): string
{
    $name = esc_html($league['name']);
    $title = '<a href="' . esc_url(bzcl_league_url($league)) . '">' . $name . '</a>';
    $country = $league['country_vi'] && $league['country'] !== 'World'
        ? '<span class="bzcl-blocktop-state">' . bzcl_img('flags', $league['flag'], 'Cờ ' . $league['country_vi'], 18) . esc_html($league['country_vi']) . '</span>'
        : '';
    return '<header class="bzcl-blocktop">' . bzcl_img('leagues', $league['logo'], 'Logo ' . $league['name'], 24) . '<h3 class="bzcl-blocktop-headtext">' . $title . '</h3>' . $country . $after . '</header>';
}

function bzcl_group_count(int $n): string
{
    return '<span class="bzcl-blocktop-quantity">' . $n . '</span>';
}

const BZCL_FIRST_ROWS = 16;

function bzcl_list_more(array $chunks): string
{
    $head = $rest = '';
    $rows = $more_rows = $more_groups = 0;
    foreach ($chunks as [$html, $n]) {
        if ($rows < BZCL_FIRST_ROWS) {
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
        . '<div class="bzcl-further"><button type="button" class="bzcl-further-action" data-more-btn>Xem thêm <b>' . $more_rows . '</b> trận · ' . $more_groups . ' giải'
        . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></div>';
}

function bzcl_match_groups(array $groups, array $opts = array()): string
{
    if (!$groups) {
        return bzcl_empty($opts['empty'] ?? 'Không có trận đấu.');
    }
    $chunks = array();
    foreach ($groups as $g) {
        $chunks[] = array(
            '<section class="bzcl-set" data-group>'
            . bzcl_league_head($g['league'], (string) apply_filters('bzcl_group_head_after', bzcl_group_count(count($g['matches'])), $g['matches'], $opts))
            . '<div class="bzcl-set-lineup">'
            . implode('', array_map(fn ($m) => bzcl_match_html($m, $opts), $g['matches']))
            . '</div></section>',
            count($g['matches']),
        );
    }
    return bzcl_list_more($chunks);
}

function bzcl_filters(array $count): string
{
    $chips = array('all' => 'Tất cả', 'live' => 'Đang đá', 'ns' => 'Sắp đá', 'done' => 'Kết thúc', 'hot' => 'Nổi bật');
    $html = '<div class="bzcl-sifter" role="toolbar" aria-label="Lọc trận">';
    foreach ($chips as $key => $label) {
        $n = (int) ($count[$key] ?? 0);
        $html .= sprintf(
            '<button type="button" class="bzcl-lozenge%s" data-filter="%s" aria-pressed="%s"%s>%s<span data-count="%2$s">%d</span></button>',
            $key === 'all' ? ' bzcl-be-active' : '',
            esc_attr($key),
            $key === 'all' ? 'true' : 'false',
            $n === 0 ? ' disabled' : '',
            esc_html($label),
            $n
        );
    }
    return $html . '</div>';
}

function bzcl_table(array $rows, array $opts = array()): string
{
    if (!$rows) {
        return bzcl_empty('Chưa có bảng xếp hạng.');
    }
    $compact = !empty($opts['compact']);
    $highlight = array_map('intval', $opts['highlight'] ?? array());
    $limit = (int) ($opts['limit'] ?? 0);
    $rows = $limit ? array_slice($rows, 0, $limit) : $rows;
    $head = $compact
        ? '<tr><th>#</th><th class="bzcl-be-team">Đội</th><th>Tr</th><th>HS</th><th>Đ</th></tr>'
        : '<tr><th>#</th><th class="bzcl-be-team">Đội</th><th>Tr</th><th>T</th><th>H</th><th>B</th><th class="bzcl-be-wide">BT</th><th class="bzcl-be-wide">BB</th><th>HS</th><th>Đ</th><th class="bzcl-be-form">Phong độ</th></tr>';
    $body = '';
    foreach ($rows as $r) {
        [$zone, $label] = $r['zone'] ?? array('', '');
        $team = '<td class="bzcl-be-team">' . bzcl_img('teams', $r['team']['logo'], 'Logo ' . $r['team']['name'], 20) . '<span>' . esc_html($r['team']['name']) . '</span></td>';
        $gd = (int) $r['gd'];
        $cells = $compact
            ? sprintf('<td>%d</td><td>%s</td><td><b>%d</b></td>', $r['pl'], ($gd > 0 ? '+' : '') . $gd, $r['pts'])
            : sprintf(
                '<td>%d</td><td>%d</td><td>%d</td><td>%d</td><td class="bzcl-be-wide">%d</td><td class="bzcl-be-wide">%d</td><td>%s</td><td><b>%d</b></td><td class="bzcl-be-form">%s</td>',
                $r['pl'], $r['w'], $r['d'], $r['l'], $r['gf'], $r['ga'], ($gd > 0 ? '+' : '') . $gd, $r['pts'], bzcl_form((string) $r['form'])
            );
        $body .= sprintf(
            '<tr class="%s"><td><span class="bzcl-rank%s">%d</span></td>%s%s</tr>',
            in_array((int) $r['team']['id'], $highlight, true) ? 'bzcl-be-highlight' : '',
            $zone ? ' bzcl-zone-' . esc_attr($zone) . ($label ? '" title="' . esc_attr($label) : '') : '',
            $r['rk'],
            $team,
            $cells
        );
    }
    $html = '<div class="bzcl-datagrid-casing"><table class="bzcl-datagrid' . ($compact ? ' bzcl-datagrid bzcl-be-compact' : '') . '"><thead>' . $head . '</thead><tbody>' . $body . '</tbody></table></div>';
    return $html;
}

function bzcl_form(string $form): string
{
    $map = array('W' => array('w', 'T'), 'D' => array('d', 'H'), 'L' => array('l', 'B'));
    $html = '<span class="bzcl-fillin">';
    foreach (str_split(substr(strtoupper($form), -5)) as $c) {
        if (isset($map[$c])) {
            $html .= '<i class="bzcl-be-' . $map[$c][0] . '">' . $map[$c][1] . '</i>';
        }
    }
    return $html . '</span>';
}

function bzcl_tables(array $groups, array $opts = array()): string
{
    if (!$groups) {
        return bzcl_empty('Chưa có bảng xếp hạng.');
    }
    $html = '';
    foreach ($groups as $g) {
        $html .= count($groups) > 1 && $g['name'] ? '<h3 class="bzcl-subhead">' . esc_html($g['name']) . '</h3>' : '';
        $html .= bzcl_table($g['rows'], $opts);
    }
    return $html;
}

function bzcl_empty(string $text): string
{
    return '<div class="bzcl-noneyet"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 16.5v.5"/></svg><p>' . esc_html($text) . '</p></div>';
}

function bzcl_breadcrumbs(array $items): string
{
    $items = array_merge(array(array('Trang chủ', home_url('/'))), $items);
    $html = '<nav class="bzcl-route" aria-label="Breadcrumb"><ol>';
    $ld = array();
    foreach ($items as $i => $item) {
        $last = $i === count($items) - 1;
        $html .= '<li>' . (!$last && !empty($item[1]) ? '<a href="' . esc_url($item[1]) . '">' . esc_html($item[0]) . '</a>' : '<span aria-current="page">' . esc_html($item[0]) . '</span>') . '</li>';
        $ld[] = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0]) + (!empty($item[1]) ? array('item' => $item[1]) : array());
    }
    bzcl_jsonld(array('@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $ld));
    return $html . '</ol></nav>';
}

function bzcl_crumb_name(?int $post_id = null): string
{
    $post_id = $post_id ?: get_the_ID();
    $kw = trim(explode(',', (string) get_post_meta($post_id, 'rank_math_focus_keyword', true))[0]);
    return $kw !== '' ? mb_strtoupper(mb_substr($kw, 0, 1)) . mb_substr($kw, 1) : get_the_title($post_id);
}

function bzcl_jsonld(?array $data = null): array
{
    static $queue = array();
    if ($data !== null) {
        $queue[] = $data;
    }
    return $queue;
}

function bzcl_strip_brand(string $title): string
{
    $brand = '(?:' . preg_quote(get_bloginfo('name'), '~') . '|' . preg_quote('Bóng Đá CLB', '~') . ')';
    return trim((string) preg_replace(array('~\s*[|·–—-]\s*' . $brand . '\s*$~iu', '~^' . $brand . '\s*[|·–—-]\s*~iu'), '', $title));
}

function bzcl_page_top(array $crumbs, string $title, string $lead = '', string $attr = ''): string
{
    $lead = trim(wp_strip_all_tags($lead));
    return '<header class="bzcl-pageintro">' . bzcl_breadcrumbs($crumbs)
        . '<h2' . $attr . '>' . esc_html(bzcl_strip_brand($title)) . '</h2>'
        . ($lead !== '' ? '<p>' . esc_html(wp_trim_words($lead, 36, '…')) . '</p>' : '')
        . '</header>';
}

function bzcl_post_lead(): string
{
    return has_excerpt() ? (string) get_the_excerpt() : bzcl_post_seo('desc');
}

function bzcl_h1(): string
{
    $title = bzcl_strip_brand(html_entity_decode(wp_get_document_title(), ENT_QUOTES, 'UTF-8'));
    return $title !== '' ? $title : get_bloginfo('name');
}

function bzcl_card(string $title, string $body, string $more_url = '', string $more = 'Xem tất cả', string $class = ''): string
{
    return '<section class="bzcl-shelf' . ($class ? ' ' . esc_attr($class) : '') . '"><header class="bzcl-shelf-caption"><h2>' . esc_html($title) . '</h2>'
        . ($more_url ? '<a href="' . esc_url($more_url) . '">' . esc_html($more) . ' <span aria-hidden="true">→</span></a>' : '')
        . '</header><div class="bzcl-shelf-middle">' . $body . '</div></section>';
}

function bzcl_match_list(array $matches, string $empty): string
{
    return $matches
        ? '<div class="bzcl-set-lineup">' . implode('', array_map(fn ($m) => bzcl_match_html($m, array('date' => true)), $matches)) . '</div>'
        : bzcl_empty($empty);
}

const BZCL_ROUND_MAX = 120;
const BZCL_ROUND_PART = 60;

function bzcl_round_dates(array $matches): string
{
    $days = array_unique(array(bzcl_time($matches[0]['ts'], 'd/m'), bzcl_time(end($matches)['ts'], 'd/m')));
    return implode(' – ', $days);
}

function bzcl_round_block(array $season, int $league_id, string $kind, ?int $pick = null): string
{
    $schedule = $kind === 'lich-thi-dau';
    $by_round = $labels = array();
    $next = $last = null;
    $sizes = array_count_values(array_column($season['fixtures'], 'round'));
    $seen = array();
    foreach ($season['fixtures'] as $m) {
        $round = $m['round'];
        $key = $round;
        if ($sizes[$round] > BZCL_ROUND_MAX) {
            $seen[$round] = ($seen[$round] ?? -1) + 1;
            $key = $round . '#' . intdiv($seen[$round], BZCL_ROUND_PART);
        }
        $by_round[$key][] = $m;
        $labels[$key] = $round;
        $state = bzcl_state($m);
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
        return '<section class="bzcl-shelf"><header class="bzcl-shelf-caption"><h2>' . esc_html(BZCL_LEAGUE_TABS[$kind]) . '</h2></header><div class="bzcl-shelf-middle">' . bzcl_empty('Chưa có trận đấu.') . '</div></section>';
    }
    $default = $schedule ? ($next ?? end($names)) : ($last ?? $names[0]);
    $index = $pick !== null && isset($names[$pick]) ? $pick : (int) array_search($default, $names, true);
    $options = '';
    foreach ($names as $i => $name) {
        $options .= '<option value="' . $i . '"' . selected($i, $index, false) . '>' . esc_html(bzcl_round($labels[$name]) . ($labels[$name] === $name ? '' : ' · ' . bzcl_round_dates($by_round[$name]))) . '</option>';
    }
    $arrow = fn (int $i, string $label, string $glyph) => isset($names[$i])
        ? '<button type="button" class="bzcl-daystep-action" data-round-go="' . $i . '" aria-label="' . $label . '">' . $glyph . '</button>'
        : '<span class="bzcl-daystep-action" aria-disabled="true">' . $glyph . '</span>';
    $id = 'bzcl-round-' . $kind;
    $pager = '<div class="bzcl-daystep">' . $arrow($index - 1, 'Vòng trước', '‹')
        . '<label class="screen-reader-text" for="' . $id . '">Chọn vòng</label><select id="' . $id . '" name="vong" data-round-pick>' . $options . '</select>'
        . $arrow($index + 1, 'Vòng sau', '›') . '</div>';
    $matches = $by_round[$names[$index]] ?? array();
    $body = $pick === null && ($schedule ? $next === null : $last === null)
        ? bzcl_empty($schedule ? 'Chưa có lịch thi đấu mới — chọn vòng ở trên để xem lại.' : 'Chưa có kết quả.')
        : bzcl_match_list($schedule ? $matches : array_reverse($matches), 'Không có trận đấu.');
    return '<section class="bzcl-shelf" data-round="' . esc_attr($kind) . '" data-lg="' . $league_id . '" data-mua="' . (int) $season['season'] . '">'
        . '<header class="bzcl-shelf-caption"><h2>' . esc_html(BZCL_LEAGUE_TABS[$kind]) . '</h2>' . $pager . '</header>'
        . '<div class="bzcl-shelf-middle">' . $body . '</div></section>';
}

function bzcl_spotlight(array $matches, array $leagues, string $live_date): string
{
    if (!$matches) {
        return '';
    }
    $slides = '';
    foreach ($matches as $m) {
        $score = bzcl_score($m);
        $state = bzcl_state($m);
        $league = $leagues[$m['league']] ?? bzcl_league_record(array('id' => $m['league']));
        $team = fn (array $t) => '<span class="bzcl-maincard-squad">' . bzcl_img('teams', $t['logo'], 'Logo ' . $t['name'], 48) . '<span>' . esc_html($t['name']) . '</span></span>';
        $slides .= sprintf(
            '<a class="bzcl-maincard bzcl-be-%1$s" href="%2$s" data-mid="%3$d" data-ts="%10$d" data-state="%1$s"><span class="bzcl-maincard-series">%4$s%5$s</span>%6$s'
            . '<span class="bzcl-maincard-between"><b class="bzcl-maincard-scoreline" data-score>%7$s</b><small data-status>%8$s</small></span>%9$s</a>',
            esc_attr($state),
            esc_url(bzcl_match_url($m)),
            $m['id'],
            bzcl_img('leagues', $league['logo'], 'Logo ' . $league['name'], 16),
            esc_html($league['short']),
            $team($m['home']),
            $score ? '<b>' . $score[0] . '</b><i>-</i><b>' . $score[1] . '</b>' : '<i class="bzcl-fixture-contra">' . esc_html(bzcl_time($m['ts'])) . '</i>',
            esc_html($state === 'ns' ? bzcl_time($m['ts'], 'd/m') : bzcl_status_label($m)),
            $team($m['away']),
            $m['ts']
        );
    }
    return '<section class="bzcl-reelbox" aria-roledescription="carousel" aria-label="Tâm điểm hôm nay" data-slider data-live-date="' . esc_attr($live_date) . '">'
        . '<div class="bzcl-reelbox-viewport"><div class="bzcl-reelbox-track">' . $slides . '</div></div>'
        . '<button type="button" class="bzcl-reelbox-compass bzcl-be-prev" data-slide="-1" aria-label="Trận trước"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 6-6 6 6 6"/></svg></button>'
        . '<button type="button" class="bzcl-reelbox-compass bzcl-be-next" data-slide="1" aria-label="Trận sau"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></button>'
        . '<div class="bzcl-reelbox-dots" role="tablist" aria-label="Chọn trang"></div></section>';
}

function bzcl_icon(string $name): string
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
    ) + (BZCL_SITE['svg'] ?? array());
    return '<svg class="bzcl-symbolbit" viewBox="0 0 24 24" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

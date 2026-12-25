<?php
defined('ABSPATH') || exit;

add_filter('svst_feed_odds_keep', static fn () => ['v', 'o', 'b', 'bo']);
add_filter('svst_feed_odds_markets', static fn () => ['mw', 'ah', 'ou', 'oe', 'btts', 'h1_mw', 'h1_ah', 'h1_ou']);
add_filter('svst_feed_schema', static fn () => '3');
add_filter('svst_feed_slim', static function (array $j, string $path): array {
    if ($path === 'odds/live.json') {
        $j['odds'] = array_map(static fn ($o) => ['v' => [
            (array) ($o['v'][0] ?? []),
            svst_live_line((array) ($o['b']['33'] ?? []), 'Home', 'Away') ?: (array) ($o['v'][1] ?? []),
            svst_live_line((array) ($o['b']['36'] ?? []), 'Over', 'Under') ?: (array) ($o['v'][2] ?? []),
            (array) ($o['v'][3] ?? []),
        ]], (array) ($j['odds'] ?? []));
        unset($j['market_index']);
    }
    return $j;
}, 10, 2);

add_filter('svst_line_row', static function (array $row, array $books, array $old): array {
    $row[6] = [];
    foreach ($books as $b) {
        if ($b['ah'] && svst_pair_ok($b['ah'][1][0], $b['ah'][2][0])) {
            $row[6][$b['book']] = [$b['ah'][0], $b['ah'][1][0], $b['ah'][2][0]];
        }
    }
    $row[6] += $old[6] ?? [];
    $row[7] = ($old[7] ?? []) + $row[6];
    return $row;
}, 10, 3);

function svst_source_down(bool $seen = false): bool {
    static $down = false;
    return $down = $down || $seen;
}

function svst_api(string $path, ?callable $prepare = null): ?array {
    static $memo = null;
    if ($memo === null) {
        $memo = [];
        add_action('shutdown', static function () use (&$memo) {
            $memo = [];
        }, 0);
    }
    if (array_key_exists($path, $memo)) {
        return $memo[$path];
    }
    $res = SVST_API::get($path);
    $data = is_wp_error($res) ? null : $res['json'];
    if (is_wp_error($res) && ($res->get_error_data()['status'] ?? 503) !== 404) {
        svst_source_down(true);
    }
    if (is_array($data) && $prepare) {
        $data = $prepare($data);
    }
    return $memo[$path] = is_array($data) ? $data : null;
}

function svst_api_peek(string $path, callable $count): ?int {
    static $later = [];
    [$at] = SVST_API::stamp($path);
    if (!$at) {
        if (!$later) {
            add_action('shutdown', static function () use (&$later) {
                svst_finish_request();
                SVST_API::prefetch(array_keys($later));
            }, 1000);
        }
        $later[$path] = true;
        return null;
    }
    $res = SVST_API::get($path);
    return is_wp_error($res) ? 0 : (int) $count($res['json']);
}

function svst_feed_live(): ?array {
    return svst_api('live.json');
}

function svst_scorers_note(array $ctx): string {
    $seen = $ctx['scorers'] ? max(array_map(static fn ($p) => (int) $p['apps'], $ctx['scorers'])) : 0;
    $played = max(array(0, ...array_map(static fn ($g) => $g['rows'] ? max(array_map('intval', array_column($g['rows'], 'pl'))) : 0, array_values($ctx['standings']))));
    return $seen && $played > $seen + 2
        ? '<p class="m7-panel-note">' . esc_html("Nguồn mới chốt số bàn của cầu thủ sau $seen trận, các đội đã đá tới $played trận. Số bàn hiện tại có thể cao hơn.") . '</p>'
        : '';
}

function svst_feed_hot(): ?array {
    return svst_api('hot.json');
}

function svst_feed_sidebar(): ?array {
    return svst_api('sidebar.json');
}

function svst_feed_fixtures(string $day): ?array {
    return svst_api('fixtures/' . str_replace('-', '', $day) . '.json');
}

function svst_feed_odds(string $day): ?array {
    return svst_api('odds/' . str_replace('-', '', $day) . '.json');
}

function svst_feed_odds_live(): ?array {
    return svst_api('odds/live.json');
}

function svst_live_markets(int $fid): ?array {
    $feed = svst_feed_odds_live();
    foreach ($feed ? svst_rows($feed['schema']['fixture_index'], $feed['fixture_index'] ?? []) : [] as $f) {
        $v = (int) $f['fid'] === $fid && empty($f['finished']) ? (array) ($feed['odds'][$fid]['v'] ?? []) : [];
        if (array_filter(array_map('array_filter', $v))) {
            return svst_odds_markets([$v[0] ?? '', $v[1] ?? '', $v[2] ?? '', '', $v[3] ?? '']);
        }
    }
    return null;
}

function svst_feed_leagues(): ?array {
    return svst_api('leagues.json');
}

function svst_feed_standings_map(): ?array {
    return svst_api('standings/map.json');
}

function svst_feed_standings(int $league): ?array {
    return svst_api("standings/$league.json", static fn ($d) =>
        (int) ($d['meta']['league'] ?? 0) === $league && is_array($d['seasons'] ?? null) ? $d : null);
}

function svst_feed_season(int $league, int $season): ?array {
    return svst_api("leagues/$league/$season.json", static function ($d) use ($league) {
        if ((int) ($d['meta']['league'] ?? 0) !== $league || !is_array($d['fixtures'] ?? null)) {
            return null;
        }
        $fx = $d['schema']['fixtures'];
        $hi = array_search('h', $fx, true);
        $ai = array_search('a', $fx, true);
        $used = [];
        foreach ($d['fixtures'] as $row) {
            $used[$row[$hi]] = $used[$row[$ai]] = true;
        }
        foreach ((array) ($d['standings'] ?? []) as $group) {
            foreach ((array) $group as $row) {
                $used[$row[1]] = true;
            }
        }
        $d['teams'] = array_intersect_key($d['teams'] ?? [], $used);
        $vids = [];
        foreach ($d['teams'] as $t) {
            if (count((array) $t) >= 8 && !empty($t[7])) {
                $vids[(int) $t[7]] = true;
            }
        }
        $venues = [];
        foreach ((array) ($d['venues'] ?? []) as $v) {
            if (is_array($v) && isset($v[0]) && isset($vids[(int) $v[0]]) && count($v) > count($venues[(int) $v[0]] ?? [])) {
                $venues[(int) $v[0]] = $v;
            }
        }
        $d['venues'] = $venues;
        return $d;
    });
}

function svst_feed_match(int $league, int $fixture): ?array {
    return svst_api("match/$league/$fixture.json", static fn ($d) =>
        (int) ($d['meta']['fixture'] ?? 0) === $fixture && is_array($d['info'] ?? null) ? $d : null);
}

function svst_feed_videos(): ?array {
    return svst_api('video/live.json');
}

function svst_feed_playlists(): ?array {
    return svst_api('video/playlists.json', static function ($d) {
        $items = [];
        foreach ((array) ($d['items'] ?? []) as $p) {
            $videos = array_values(array_filter((array) ($p['videos'] ?? []), static fn ($v) => !empty($v['video_id']) && ($v['embeddable'] ?? true)));
            if (!$videos) {
                continue;
            }
            usort($videos, static fn ($a, $b) => strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''));
            $items[] = [
                'id' => $p['id'],
                'title' => $p['title'],
                'count' => (int) ($p['video_count'] ?? count($videos)),
                'latest' => (string) ($videos[0]['published_at'] ?? ''),
                'videos' => array_slice($videos, 0, 24),
            ];
        }
        usort($items, static fn ($a, $b) => strcmp($b['latest'], $a['latest']));
        return ['items' => array_slice($items, 0, 60)];
    });
}

function svst_feed_streams(bool $all = false): ?array {
    return svst_api($all ? 'video/all.json' : 'video/livestream.json',
        static fn ($d) => ($d['schema'] ?? '') === 'livestream' && is_array($d['events'] ?? null) ? $d : null);
}

const SVST_LIVE_CODES = ['1H', 'HT', '2H', 'ET', 'BT', 'P', 'LIVE', 'INT', 'SUSP'];
const SVST_DONE_CODES = ['FT', 'AET', 'PEN', 'AWD', 'WO'];
const SVST_OFF_CODES = ['PST', 'CANC', 'ABD'];

const SVST_STALE_LIVE = 4 * HOUR_IN_SECONDS;

const SVST_TOP_LEAGUES = [
    1 => 'World Cup', 4 => 'Euro', 9 => 'Copa América', 15 => 'FIFA Club World Cup', 6 => 'CAN', 7 => 'Asian Cup',
    2 => 'C1', 3 => 'C2', 848 => 'C3', 39 => 'Ngoại hạng Anh', 140 => 'La Liga', 135 => 'Serie A', 78 => 'Bundesliga',
    61 => 'Ligue 1', 340 => 'V-League', 17 => 'C1 châu Á', 5 => 'Nations League', 45 => 'FA Cup',
];

const SVST_SEASONAL_LEAGUES = [1, 4, 9, 15, 6, 7, 5, 45];

function svst_row(array $fields, $values): array {
    $row = [];
    if (is_array($values)) {
        foreach ($fields as $i => $field) {
            $row[$field] = $values[$i] ?? '';
        }
    }
    return $row;
}

function svst_rows(array $fields, $rows): array {
    return array_map(static fn ($r) => svst_row($fields, $r), is_array($rows) ? array_values($rows) : []);
}

function svst_dict(array $fields, $dict): array {
    $out = [];
    foreach ((array) $dict as $id => $values) {
        $out[$id] = svst_row($fields, $values);
    }
    return $out;
}

const SVST_VIET_TEAMS = [
    'Binh Dinh' => 'Bình Định',
    'Binh Duong' => 'Bình Dương',
    'Da Nang' => 'Đà Nẵng',
    'Dong Thap' => 'Đồng Tháp',
    'Ha Noi' => 'Hà Nội',
    'Hai Phong' => 'Hải Phòng',
    'Ho Chi Minh' => 'Hồ Chí Minh',
    'Hoang Anh Gia Lai' => 'Hoàng Anh Gia Lai',
    'Hung Yen' => 'Hưng Yên',
    'Lam Dong' => 'Lâm Đồng',
    'Nam Dinh' => 'Nam Định',
    'Pho Hien' => 'Phố Hiến',
    'Phu Dong' => 'Phù Đổng',
    'Quang Nam' => 'Quảng Nam',
    'Sanna Khanh Hoa' => 'Sanna Khánh Hòa',
    'Song Lam Nghe An' => 'Sông Lam Nghệ An',
    'Thai Nguyen' => 'Thái Nguyên',
    'Than Quang Ninh' => 'Than Quảng Ninh',
    'Xuan Thien Phu Tho' => 'Xuân Thiện Phú Thọ',
    'England' => 'Anh',
    'Spain' => 'Tây Ban Nha',
    'Italy' => 'Ý',
    'Germany' => 'Đức',
    'France' => 'Pháp',
    'Portugal' => 'Bồ Đào Nha',
    'Netherlands' => 'Hà Lan',
    'Belgium' => 'Bỉ',
    'Denmark' => 'Đan Mạch',
    'Sweden' => 'Thụy Điển',
    'Norway' => 'Na Uy',
    'Finland' => 'Phần Lan',
    'Switzerland' => 'Thụy Sĩ',
    'Austria' => 'Áo',
    'Poland' => 'Ba Lan',
    'Greece' => 'Hy Lạp',
    'Russia' => 'Nga',
    'Czechia' => 'Séc',
    'Czech Republic' => 'Séc',
    'Türkiye' => 'Thổ Nhĩ Kỳ',
    'Cyprus' => 'Síp',
    'Rep. Of Ireland' => 'Ireland',
    'Northern Ireland' => 'Bắc Ireland',
    'FYR Macedonia' => 'Bắc Macedonia',
    'Bosnia & Herzegovina' => 'Bosnia và Herzegovina',
    'Faroe Islands' => 'Quần đảo Faroe',
    'Vietnam' => 'Việt Nam',
    'Thailand' => 'Thái Lan',
    'Cambodia' => 'Campuchia',
    'Laos' => 'Lào',
    'Timor-Leste' => 'Đông Timor',
    'China' => 'Trung Quốc',
    'Chinese Taipei' => 'Đài Bắc Trung Hoa',
    'Hong Kong' => 'Hồng Kông',
    'Macau' => 'Ma Cao',
    'Mongolia' => 'Mông Cổ',
    'Japan' => 'Nhật Bản',
    'South Korea' => 'Hàn Quốc',
    'North Korea' => 'Triều Tiên',
    'India' => 'Ấn Độ',
    'Saudi Arabia' => 'Ả Rập Xê Út',
    'United Arab Emirates' => 'UAE',
    'Australia' => 'Úc',
    'USA' => 'Mỹ',
    'Dominican Republic' => 'Cộng hòa Dominica',
    'Egypt' => 'Ai Cập',
    'Morocco' => 'Ma Rốc',
    'South Africa' => 'Nam Phi',
    'South Sudan' => 'Nam Sudan',
    'Ivory Coast' => 'Bờ Biển Ngà',
    'Cape Verde Islands' => 'Cabo Verde',
    'Congo DR' => 'CHDC Congo',
    'Central African Republic' => 'Cộng hòa Trung Phi',
    'Equatorial Guinea' => 'Guinea Xích Đạo',
];

function svst_team_name(string $name): string {
    if (isset(SVST_VIET_TEAMS[$name])) {
        return SVST_VIET_TEAMS[$name];
    }
    return preg_match('/^(.+) (U\d\d)$/', $name, $m) && isset(SVST_VIET_TEAMS[$m[1]]) ? $m[2] . ' ' . SVST_VIET_TEAMS[$m[1]] : $name;
}

function svst_teams(array $fields, $dict): array {
    return array_map(static fn ($t) => ['name' => svst_team_name((string) ($t['name'] ?? ''))] + $t, svst_dict($fields, $dict));
}

function svst_state(string $code): string {
    return match (true) {
        in_array($code, SVST_LIVE_CODES, true) => 'live',
        in_array($code, SVST_DONE_CODES, true) => 'done',
        in_array($code, SVST_OFF_CODES, true) => 'off',
        default => 'upcoming',
    };
}

function svst_minute(array $m): string {
    if ($m['el'] === '' || $m['el'] === null) {
        return '';
    }
    return $m['el'] . ($m['ex'] !== '' && $m['ex'] !== null && (int) $m['ex'] > 0 ? '+' . (int) $m['ex'] : '') . "'";
}

function svst_status_label(array $m): string {
    return match ($m['sts']) {
        '1H', '2H' => svst_minute($m) ?: 'Live',
        'ET' => 'HP ' . svst_minute($m),
        'HT' => 'HT',
        'BT' => 'Nghỉ HP',
        'P' => 'Pen',
        'LIVE' => 'Live',
        'INT' => 'Gián đoạn',
        'SUSP' => 'Tạm dừng',
        'FT' => 'KT',
        'AET' => 'KT HP',
        'PEN' => 'KT Pen',
        'AWD' => 'Xử thắng',
        'WO' => 'W.O',
        'PST' => 'Hoãn',
        'CANC' => 'Hủy',
        'ABD' => 'Bỏ dở',
        'TBD' => 'Chờ',
        default => $m['tm'] ?: svst_time($m['ts']),
    };
}

function svst_match(array $r, array $teams = []): array {
    $team = static fn ($id) => ($teams[$id] ?? null) ?: ['id' => $id, 'name' => 'Đội ' . $id, 'logo' => "$id.png"];
    $m = [
        'id' => (int) $r['id'],
        'ts' => (int) $r['ts'],
        'tm' => (string) ($r['tm'] ?? ''),
        'lg' => (int) ($r['lg'] ?? 0),
        'season' => (int) ($r['ss'] ?? 0),
        'round' => (string) ($r['rd'] ?? ''),
        'home' => $team($r['h']),
        'away' => $team($r['a']),
        'gh' => $r['gh'] ?? '',
        'ga' => $r['ga'] ?? '',
        'hth' => $r['hth'] ?? '',
        'hta' => $r['hta'] ?? '',
        'pnh' => $r['pnh'] ?? '',
        'pna' => $r['pna'] ?? '',
        'sts' => ($r['sts'] ?? '') ?: 'NS',
        'stl' => (string) ($r['stl'] ?? ''),
        'el' => $r['el'] ?? '',
        'ex' => $r['ex'] ?? '',
        'venue' => (string) explode('|', (string) ($r['vid'] ?? ''))[0],
        'city' => (string) (explode('|', (string) ($r['vid'] ?? ''))[1] ?? ''),
        'referee' => (string) ($r['rf'] ?? ''),
        'detail' => !isset($r['md']) || !empty($r['md']),
        'hot' => !empty($r['hot']),
    ];
    $m['state'] = svst_state($m['sts']);
    $m['label'] = svst_status_label($m);
    if ($m['state'] === 'live' && $m['ts'] && $m['ts'] < time() - SVST_STALE_LIVE) {
        $m['state'] = 'off';
        $m['label'] = '—';
    }
    $m['has_score'] = is_numeric($m['gh']) && is_numeric($m['ga']) && $m['state'] !== 'upcoming' && $m['label'] !== '—';
    $m['winner'] = $m['has_score'] && $m['state'] === 'done'
        ? (((int) $m['gh'] <=> (int) $m['ga']) ?: ((int) $m['pnh'] <=> (int) $m['pna']))
        : 0;
    return $m;
}

function svst_match_feed(?array $feed): array {
    $out = ['meta' => $feed['meta'] ?? [], 'leagues' => [], 'matches' => [], 'lm' => []];
    $schema = $feed['schema'] ?? [];
    if (!$feed || empty($schema['matches'])) {
        return $out;
    }
    $teams = svst_teams($schema['teams'] ?? ['id', 'name', 'logo'], $feed['teams'] ?? []);
    $out['leagues'] = svst_dict($schema['leagues'] ?? [], $feed['leagues'] ?? []);
    foreach ((array) ($feed['lm'] ?? []) as $id => $row) {
        $out['lm'][$id] = svst_row(['season', 'count', 'id', 'cap'], $row);
    }
    foreach ((array) $feed['matches'] as $row) {
        $out['matches'][] = svst_match(svst_row($schema['matches'], $row), $teams);
    }
    return $out;
}

function svst_live(): array {
    static $live;
    if ($live === null) {
        $feed = svst_match_feed(svst_feed_live());
        $feed['matches'] = array_values(array_filter($feed['matches'], static fn ($m) => $m['state'] === 'live'));
        $updated = (int) ($feed['meta']['updated_ts'] ?? 0);
        $feed['updated'] = $updated;
        $feed['stale'] = $updated && $updated < time() - 30 * MINUTE_IN_SECONDS;
        $live = $feed;
    }
    return $live;
}

function svst_group_by_league(array $matches, array $leagues): array {
    $groups = [];
    foreach ($matches as $m) {
        $groups[$m['lg']][] = $m;
    }
    $order = array_flip(array_map('intval', array_keys($leagues)));
    $top = array_flip(array_keys(SVST_TOP_LEAGUES));
    uksort($groups, static fn ($a, $b) =>
        [$top[$a] ?? 999, $order[$a] ?? 9999, $a] <=> [$top[$b] ?? 999, $order[$b] ?? 9999, $b]);

    $out = [];
    foreach ($groups as $lid => $items) {
        usort($items, static fn ($x, $y) => [$x['ts'], $x['id']] <=> [$y['ts'], $y['id']]);
        $out[] = ['league' => ($leagues[$lid] ?? null) ?: ['id' => $lid, 'name' => 'Giải ' . $lid], 'matches' => $items];
    }
    return $out;
}

const SVST_VIET_LEAGUES = [
    667 => 'Giao hữu câu lạc bộ',
    1039 => 'Cúp quốc tế Ngoại hạng Anh',
];

function svst_league_name(array $league): string {
    return SVST_VIET_LEAGUES[(int) ($league['id'] ?? 0)] ?? (($league['name_vi'] ?? '') ?: ($league['name'] ?? ''));
}

function svst_country_name(array $league): string {
    return ($league['country_vi'] ?? '') ?: ($league['country'] ?? '');
}

function svst_handicaps(array $block, string $bt): array {
    $at = array_flip(svst_fields($block['schema']['odds'] ?? null, ['bk', 'bt', 'value', 'odd', 'handicap', 'suspended', 'open']));
    $rows = [];
    foreach ((array) ($block['odds'] ?? []) as $r) {
        if ((string) ($r[$at['bt']] ?? '') === $bt) {
            $r[$at['bt']] = '4';
            $rows[] = $r;
        }
    }
    $out = [];
    foreach (svst_odds_compare(['odds' => $rows] + $block) as $b) {
        if ($b['ah'] && svst_pair_ok($b['ah'][1][0], $b['ah'][2][0])) {
            [$line, $home, $away] = $b['ah'];
            $out[$b['book']] = [
                ['line' => $line, 'home' => $home[0], 'away' => $away[0]],
                ['line' => $line, 'home' => $home[1], 'away' => $away[1]],
            ];
        }
    }
    return $out;
}

function svst_match_bookmakers(array $feed): array {
    $best = $feed['odds_best'] ?? [];
    $row = $best['row'] ?? [];
    $handicaps = ['ah' => svst_handicaps((array) ($feed['odds'] ?? []), '4'), 'h1_ah' => svst_handicaps((array) ($feed['odds'] ?? []), '19')];
    $out = [];
    foreach ((array) ($best['bookmakers'] ?? []) as $b) {
        [$id, $name] = $b;
        if (empty($row['b'][$id])) {
            continue;
        }
        $book = [
            'id' => (int) $id,
            'name' => (string) $name,
            'now' => svst_odds_markets($row['b'][$id]),
            'open' => !empty($row['bo'][$id]) ? svst_odds_markets($row['bo'][$id]) : null,
        ];
        foreach ($handicaps as $mk => $pairs) {
            $book['now'][$mk] = $pairs[$name][0] ?? [];
            if ($book['open']) {
                $book['open'][$mk] = $pairs[$name][1] ?? [];
            }
        }
        $out[] = $book;
    }
    return $out;
}

function svst_day_count(string $route, string $day): int {
    $limits = ['fixtures' => 60, 'results' => 0, 'odds' => 14];
    if (!isset($limits[$route]) || !svst_is_day($day) || $day < '2020-01-01' || $day > svst_day($limits[$route])) {
        return 0;
    }
    $key = "svst_n_{$route}_" . str_replace('-', '', $day);
    $n = get_transient($key);
    if ($n !== false) {
        return (int) $n;
    }
    $compact = str_replace('-', '', $day);
    $n = $route === 'odds'
        ? svst_api_peek("odds/$compact.json", static fn ($d) => count((array) ($d['fixture_index'] ?? [])))
        : svst_api_peek("fixtures/$compact.json", static function ($d) use ($route) {
            $count = svst_count_states(svst_match_feed($d)['matches']);
            return $route === 'results' ? $count['done'] : $count['all'];
        });
    if ($n === null) {
        return 1;
    }
    set_transient($key, $n, $day < svst_day(-1) ? DAY_IN_SECONDS : 15 * MINUTE_IN_SECONDS);
    return $n;
}

function svst_count_states(array $matches): array {
    $count = ['all' => count($matches), 'live' => 0, 'upcoming' => 0, 'done' => 0, 'off' => 0];
    foreach ($matches as $m) {
        $count[$m['state']]++;
    }
    return $count;
}

function svst_round_label(string $round): string {
    $map = [
        '/^Regular Season - (\d+)$/i' => 'Vòng $1',
        '/^League Stage - (\d+)$/i' => 'Lượt $1',
        '/^Group Stage - (\d+)$/i' => 'Vòng bảng - Lượt $1',
        '/^Group ([A-Z]) - (\d+)$/i' => 'Bảng $1 - Lượt $2',
        '/^Round of 16$/i' => 'Vòng 1/8',
        '/^Round of 32$/i' => 'Vòng 1/16',
        '/^Quarter-finals$/i' => 'Tứ kết',
        '/^Semi-finals$/i' => 'Bán kết',
        '/^3rd Place Final$/i' => 'Tranh hạng ba',
        '/^Final$/i' => 'Chung kết',
        '/^(\d+)(?:st|nd|rd|th) Round$/i' => 'Vòng $1',
        '/^Knockout Round Play-offs$/i' => 'Play-off loại trực tiếp',
        '/^Play-offs$/i' => 'Play-off',
    ];
    foreach ($map as $pattern => $label) {
        if (preg_match($pattern, $round)) {
            return preg_replace($pattern, $label, $round);
        }
    }
    return $round;
}

function svst_season_year(string $code): int {
    return $code === '' ? 0 : 2000 + (int) base_convert($code, 36, 10);
}

const SVST_STAT_LABELS = [
    'Ball Possession' => 'Kiểm soát bóng',
    'expected_goals' => 'Bàn thắng kỳ vọng (xG)',
    'Total Shots' => 'Tổng cú sút',
    'Shots on Goal' => 'Sút trúng đích',
    'Shots off Goal' => 'Sút ra ngoài',
    'Blocked Shots' => 'Sút bị chặn',
    'Shots insidebox' => 'Sút trong vòng cấm',
    'Shots outsidebox' => 'Sút ngoài vòng cấm',
    'Corner Kicks' => 'Phạt góc',
    'Fouls' => 'Phạm lỗi',
    'Offsides' => 'Việt vị',
    'Yellow Cards' => 'Thẻ vàng',
    'Red Cards' => 'Thẻ đỏ',
    'Goalkeeper Saves' => 'Cứu thua',
    'Total passes' => 'Tổng đường chuyền',
    'Passes accurate' => 'Chuyền chính xác',
    'Passes %' => 'Tỷ lệ chuyền (%)',
    'goals_prevented' => 'Bàn thua ngăn chặn',
];

function svst_stat_label(string $type): string {
    return SVST_STAT_LABELS[$type] ?? $type;
}

function svst_event_kind(array $e): array {
    $detail = strtolower((string) $e['detail']);
    return match (true) {
        $e['type'] === 'Goal' && str_contains($detail, 'own') => ['og', 'Phản lưới'],
        $e['type'] === 'Goal' && str_contains($detail, 'missed') => ['miss', 'Hỏng phạt đền'],
        $e['type'] === 'Goal' && str_contains($detail, 'penalty') => ['pen', 'Phạt đền'],
        $e['type'] === 'Goal' => ['goal', 'Bàn thắng'],
        $e['type'] === 'Card' && str_contains($detail, 'second') => ['red', 'Thẻ vàng thứ 2'],
        $e['type'] === 'Card' && str_contains($detail, 'red') => ['red', 'Thẻ đỏ'],
        $e['type'] === 'Card' => ['yellow', 'Thẻ vàng'],
        strtolower($e['type']) === 'subst' => ['sub', 'Thay người'],
        $e['type'] === 'Var' => ['var', 'VAR: ' . $e['detail']],
        default => ['other', (string) $e['detail']],
    };
}

function svst_num($value): string {
    if ($value === '' || $value === null || !is_numeric($value)) {
        return '';
    }
    return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
}

function svst_line($value, bool $signed = false): string {
    if (!is_numeric($value)) {
        return '';
    }
    $v = (float) $value;
    $abs = abs($v);
    $text = fmod($abs * 4, 2) == 1.0 ? svst_num($abs - 0.25) . '-' . svst_num($abs + 0.25) : svst_num($abs);
    return ($signed && $v < 0 ? '-' : ($signed && $v > 0 ? '+' : '')) . $text;
}

function svst_odds_markets(array $v): array {
    $pick = static fn ($i, $fields) => is_array($v[$i] ?? null) ? svst_row($fields, $v[$i]) : [];
    return [
        'mw' => $pick(0, ['home', 'draw', 'away']),
        'ah' => $pick(1, ['line', 'home', 'away']),
        'ou' => $pick(2, ['line', 'over', 'under']),
        'oe' => $pick(3, ['odd', 'even']),
        'btts' => $pick(4, ['yes', 'no']),
        'h1_mw' => $pick(5, ['home', 'draw', 'away']),
        'h1_ah' => $pick(6, ['line', 'home', 'away']),
        'h1_ou' => $pick(7, ['line', 'over', 'under']),
    ];
}

const SVST_STANDING_FIELDS = ['rk', 'tid', 'pl', 'w', 'd', 'l', 'gf', 'ga', 'gd', 'pts', 'form', 'st', 'desc', 'grp'];

function svst_zone(string $desc): string {
    $d = strtolower($desc);
    return match (true) {
        $d === '' => '',
        str_contains($d, 'relegation') && !str_contains($d, 'play') => 'down',
        str_contains($d, 'relegation') => 'down-po',
        str_contains($d, 'champions league') || str_contains($d, 'promotion') && !str_contains($d, 'play') && !str_contains($d, 'europa') && !str_contains($d, 'conference') => 'z1',
        str_contains($d, 'europa league') => 'z2',
        str_contains($d, 'conference') => 'z3',
        default => 'z4',
    };
}

const SVST_ZONE_TEXT = [
    'Promotion' => 'Suất', 'Champions League' => 'Champions League', 'Europa League' => 'Europa League',
    'Conference League' => 'Conference League', 'Relegation' => 'Xuống hạng', 'League phase' => 'vòng phân hạng',
    'Qualifiers' => 'vòng loại', 'Play Offs' => 'play-off', 'Playoffs' => 'play-off', 'Next Round' => 'Đi tiếp',
    'Round of 16' => 'vòng 1/8', 'Knockout' => 'vòng loại trực tiếp',
];

function svst_zone_text(string $desc): string {
    return trim(strtr(str_replace(['(', ')', ' - '], ['', '', ' '], $desc), SVST_ZONE_TEXT));
}

function svst_standing_groups($groups, array $teams): array {
    $out = [];
    foreach ((array) $groups as $group) {
        $rows = [];
        foreach ((array) $group as $values) {
            $r = svst_row(SVST_STANDING_FIELDS, $values);
            $r['team'] = ($teams[$r['tid']] ?? null) ?: ['id' => $r['tid'], 'name' => 'Đội ' . $r['tid'], 'logo' => $r['tid'] . '.png'];
            $r['zone'] = svst_zone((string) $r['desc']);
            $rows[] = $r;
        }
        if ($rows) {
            $out[] = ['name' => (string) $rows[0]['grp'], 'rows' => $rows];
        }
    }
    return $out;
}

function svst_league_catalog(): array {
    static $catalog;
    if ($catalog !== null) {
        return $catalog;
    }
    $feed = svst_feed_leagues();
    $catalog = [];
    foreach ((array) ($feed['d'] ?? []) as $row) {
        $l = svst_row($feed['_l'], $row);
        $catalog[(int) $l['id']] = $l;
    }
    return $catalog;
}

function svst_standings_catalog(): array {
    static $catalog;
    if ($catalog !== null) {
        return $catalog;
    }
    $feed = svst_feed_standings_map();
    $catalog = [];
    foreach ((array) ($feed['d'] ?? []) as $row) {
        $l = svst_row($feed['_l'], $row);
        $l['seasons'] = array_map('svst_season_year', str_split((string) $l['y']));
        $catalog[(int) $l['id']] = $l;
    }
    return $catalog;
}

function svst_by_country(array $leagues): array {
    $out = [];
    foreach ($leagues as $l) {
        $out[svst_country_name($l) ?: 'Khác'][] = $l;
    }
    uksort($out, static fn ($a, $b) => [$a !== 'Quốc tế', $a !== 'Việt Nam', remove_accents($a)] <=> [$b !== 'Quốc tế', $b !== 'Việt Nam', remove_accents($b)]);
    return $out;
}

function svst_match_detail(array $feed, array $m): array {
    $s = $feed['schema'];
    $hid = (int) $m['home']['id'];

    $teams = [];
    foreach ([$feed['standings_mini']['teams'] ?? [], $feed['h2h']['teams'] ?? [], $feed['teams'] ?? []] as $dict) {
        $teams = svst_teams(['id', 'name', 'logo'], $dict) + $teams;
    }
    $fields = $feed['team_context']['schema']['fixtures'] ?? [];
    foreach (['home', 'away'] as $side) {
        $block = $feed['team_context'][$side] ?? [];
        foreach (array_merge($block['recent'] ?? [], $block['next'] ?? []) as $row) {
            $row = svst_row($fields, $row);
            if (empty($teams[$row['h'] ?? 0]) || empty($teams[$row['a'] ?? 0])) {
                $season = svst_feed_season((int) $m['lg'], (int) $m['season']);
                $teams += svst_teams($season['schema']['teams'] ?? ['id', 'name'], $season['teams'] ?? []);
                break 2;
            }
        }
    }

    $events = svst_rows($s['events'] ?? [], $feed['events'] ?? []);
    foreach ($events as &$e) {
        [$e['kind'], $e['text']] = svst_event_kind($e);
        $e['side'] = (int) $e['tid'] === $hid ? 'home' : 'away';
    }
    unset($e);

    $goals = ['home' => [], 'away' => []];
    foreach ($events as $e) {
        if (in_array($e['kind'], ['goal', 'pen', 'og'], true)) {
            $goals[$e['side']][] = $e['pn'] . ' ' . $e['el'] . ($e['ex'] ? '+' . $e['ex'] : '') . "'" . ($e['kind'] === 'pen' ? ' (P)' : ($e['kind'] === 'og' ? ' (OG)' : ''));
        }
    }

    $lineups = [];
    foreach (svst_rows($s['lineups'] ?? [], $feed['lineups'] ?? []) as $l) {
        $side = (int) $l['tid'] === $hid ? 'home' : 'away';
        $lineups[$side] = $l + ['xi' => [], 'subs' => [], 'rows' => []];
    }
    $ratings = [];
    foreach (svst_rows($s['players'] ?? [], $feed['players'] ?? []) as $p) {
        $ratings[$p['pid']] = $p['rating'];
    }
    foreach (['xi', 'subs'] as $key) {
        foreach (svst_rows($s[$key] ?? [], $feed[$key] ?? []) as $p) {
            $side = (int) $p['tid'] === $hid ? 'home' : 'away';
            if (!isset($lineups[$side])) {
                continue;
            }
            $p['rating'] = $ratings[$p['pid']] ?? '';
            $lineups[$side][$key][] = $p;
            if ($key === 'xi' && preg_match('/^(\d+):(\d+)$/', (string) $p['grid'], $g)) {
                $lineups[$side]['rows'][(int) $g[1]][(int) $g[2]] = $p;
            }
        }
    }
    foreach ($lineups as &$l) {
        ksort($l['rows']);
        foreach ($l['rows'] as &$row) {
            krsort($row);
        }
        unset($row);
    }
    unset($l);

    $list = static function (array $block, array $schema) use ($teams) {
        $out = [];
        foreach ((array) $block as $row) {
            $out[] = svst_match(svst_row($schema, $row), $teams);
        }
        return $out;
    };

    $h2h = $list($feed['h2h']['matches'] ?? [], $feed['h2h']['schema'] ?? []);
    usort($h2h, static fn ($a, $b) => $b['ts'] <=> $a['ts']);

    $context = [];
    foreach (['home', 'away'] as $side) {
        $block = $feed['team_context'][$side] ?? [];
        $schema = $feed['team_context']['schema']['fixtures'] ?? [];
        $context[$side] = [
            'form' => (string) ($block['form'] ?? ''),
            'recent' => $list($block['recent'] ?? [], $schema),
            'next' => $list($block['next'] ?? [], $schema),
        ];
    }

    $mini = $feed['standings_mini'] ?? [];
    $standings = !empty($mini['table'])
        ? svst_standing_groups([$mini['table']], $teams)
        : svst_standing_groups($feed['standings']['standings'] ?? [], $teams);

    $odds = null;
    $row = $feed['main_odds']['row'] ?? null;
    if (is_array($row) && count($row) > 10) {
        $bk = array_column((array) ($feed['main_odds']['bookmakers'] ?? []), 1, 0);
        $odds = [
            'bookmaker' => $bk[$row[0]] ?? '',
            'now' => svst_odds_markets(array_slice($row, 1, 10)),
            'open' => is_array($row[12] ?? null) ? svst_odds_markets($row[12]) : null,
            'cs' => is_array($row[10] ?? null) ? $row[10] : [],
            'cs_open' => array_column((array) ($row[12][9] ?? []), 1, 0),
            'books' => svst_match_bookmakers($feed),
        ];
        $own = current(array_filter($odds['books'], static fn ($b) => $b['name'] === $odds['bookmaker']));
        foreach (['ah', 'h1_ah'] as $mk) {
            $odds['now'][$mk] = $own['now'][$mk] ?? [];
            if ($odds['open']) {
                $odds['open'][$mk] = $own['open'][$mk] ?? [];
            }
        }
    }

    $live = $m['state'] !== 'done' && time() >= (int) $m['ts'] - 15 * MINUTE_IN_SECONDS ? svst_live_markets((int) $m['id']) : null;
    if ($live) {
        $odds = ['bookmaker' => 'Kèo trực tiếp', 'now' => $live, 'open' => null, 'cs' => [], 'cs_open' => [], 'books' => [], 'live' => true];
    }

    $prediction = $feed['prediction'] ?? [];
    return [
        'events' => $events,
        'goals' => $goals,
        'stats' => svst_rows($feed['stats_summary']['schema']['summary'] ?? ['type', 'home', 'away'], $feed['stats_summary']['summary'] ?? []),
        'lineups' => isset($lineups['home'], $lineups['away']) ? $lineups : [],
        'h2h' => $h2h,
        'context' => $context,
        'standings' => $standings,
        'odds' => $odds,
        'prediction' => !empty($prediction['percent']) ? $prediction : null,
        'cards' => $feed['event_notes']['cards'] ?? [],
    ];
}


function svst_active_leagues(): ?array {
    static $ids = false;
    if ($ids !== false) {
        return $ids;
    }
    $cached = get_transient('svst_active_lg');
    if (is_array($cached)) {
        return $ids = $cached;
    }
    $seen = (array) get_option('svst_active_seen', []);
    $window = [];
    for ($i = -3; $i <= 10; $i++) {
        $window[] = svst_day($i);
    }
    foreach ($window as $day) {
        $found = null;
        svst_api_peek('fixtures/' . str_replace('-', '', $day) . '.json', static function ($d) use (&$found) {
            $found = array_map('intval', array_keys((array) ($d['leagues'] ?? [])));
            return 1;
        });
        if ($found) {
            $seen[$day] = $found;
        }
    }
    $seen = array_intersect_key($seen, array_flip($window));
    update_option('svst_active_seen', $seen, false);
    $ids = [];
    foreach ($seen as $list) {
        foreach ($list as $id) {
            $ids[$id] = true;
        }
    }
    if (!$ids) {
        return $ids = null;
    }
    set_transient('svst_active_lg', $ids, count($seen) < count($window) ? 15 * MINUTE_IN_SECONDS : HOUR_IN_SECONDS);
    return $ids;
}

function svst_top_leagues(int $limit = 12): array {
    $active = svst_active_leagues();
    $out = array_filter(SVST_TOP_LEAGUES, static fn ($id) => $active ? isset($active[$id]) : !in_array($id, SVST_SEASONAL_LEAGUES, true), ARRAY_FILTER_USE_KEY);
    return array_slice($out, 0, $limit, true);
}

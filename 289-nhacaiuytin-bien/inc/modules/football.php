<?php
defined('ABSPATH') || exit;

final class UTBI
{
    public const FEATURED = array(
        39 => array('Ngoại hạng Anh', 'ngoai-hang-anh'),
        140 => array('La Liga', 'vdqg-tay-ban-nha'),
        135 => array('Serie A', 'vdqg-y'),
        78 => array('Bundesliga', 'vdqg-duc'),
        61 => array('Ligue 1', 'vdqg-phap'),
        2 => array('Cúp C1', 'cup-c1-chau-au'),
        340 => array('V-League 1', 'v-league-1'),
        1 => array('World Cup', 'world-cup'),
    );

    public const DEFAULT_STANDINGS = 39;

    public const LIVE = array('1H', 'HT', '2H', 'ET', 'BT', 'P', 'LIVE', 'INT', 'SUSP');
    public const DONE = array('FT', 'AET', 'PEN', 'AWD', 'WO');
    public const OFF = array('PST', 'CANC', 'ABD');

    public const FIXTURE_FIELDS = array('id', 'ts', 'dt', 'tm', 'p1', 'p2', 'rf', 'lg', 'ss', 'rd', 'std', 'h', 'a', 'hw', 'aw', 'gh', 'ga', 'hth', 'hta', 'fth', 'fta', 'eth', 'eta', 'pnh', 'pna', 'stl', 'sts', 'el', 'ex', 'vid', 'hs', 'hot', 'hr', 'od', 'md');
    public const STANDING_FIELDS = array('rk', 'tid', 'pl', 'w', 'd', 'l', 'gf', 'ga', 'gd', 'pts', 'form', 'st', 'desc', 'grp');
}

function utbi_feed_slim(array $j, string $path): array
{
    unset($j['venues'], $j['lm'], $j['_lm']);
    if (preg_match('~^odds/\d~', $path)) {
        $keep = array_flip(array_intersect_key(array_flip((array) ($j['schema']['odds']['v'] ?? array())), array_flip((array) apply_filters('utbi_feed_odds_markets', array('mw', 'ah', 'ou'), 'v'))));
        $mask = function ($row) use ($keep) {
            $row = is_array($row) ? $row : array();
            foreach ($row as $i => $_) {
                if (!isset($keep[$i])) {
                    $row[$i] = null;
                }
            }
            return $row;
        };
        foreach ((array) ($j['odds'] ?? array()) as $fid => $o) {
            $j['odds'][$fid] = array('s' => $mask($o['s'] ?? null), 'v' => $mask($o['v'] ?? null), 'o' => $mask($o['o'] ?? null))
                + array_map(fn ($books) => array_map($mask, $books), array_intersect_key($o, array('b' => 1, 'bo' => 1)));
        }
        unset($j['bookmaker_index']);
    } elseif (str_starts_with($path, 'match/')) {
        if (isset($j['odds']['odds']) && is_array($j['odds']['odds'])) {
            $bt = array_search('bt', (array) ($j['odds']['schema']['odds'] ?? array()), true);
            $bt = $bt === false ? 1 : $bt;
            $j['odds']['odds'] = array_values(array_filter($j['odds']['odds'], fn ($r) => in_array((string) ($r[$bt] ?? ''), array('1', '4', '5', '6', '19'), true)));
            unset($j['odds']['bets']);
        }
        unset($j['odds_best'], $j['odds_prematch'], $j['standings'], $j['related'], $j['related_mini'], $j['event_notes'], $j['coverage']);
    } elseif (str_starts_with($path, 'leagues/')) {
        $s = $j['schema'] ?? array();
        $used = array();
        $fx = array_flip((array) ($s['fixtures'] ?? array()));
        foreach ((array) ($j['fixtures'] ?? array()) as $row) {
            foreach (array('h', 'a') as $k) {
                if (isset($fx[$k], $row[$fx[$k]])) {
                    $used[(string) $row[$fx[$k]]] = true;
                }
            }
        }
        $st = array_flip((array) ($s['standings'] ?? array()));
        foreach ((array) ($j['standings'] ?? array()) as $group) {
            foreach ((array) $group as $row) {
                if (isset($st['tid']) && is_array($row) && isset($row[$st['tid']])) {
                    $used[(string) $row[$st['tid']]] = true;
                }
            }
        }
        if ($used && is_array($j['teams'] ?? null)) {
            $j['teams'] = array_intersect_key($j['teams'], $used);
        }
    }
    return $j;
}
add_filter('utbi_feed_slim', 'utbi_feed_slim', 10, 2);

function utbi_feed_live(array $j, string $path, array $old): array
{
    if ($path !== 'odds/live.json') {
        return $j;
    }
    $at = array_flip((array) ($j['schema']['odds']['v'] ?? array()));
    $keep = array();
    foreach ((array) ($j['odds'] ?? array()) as $fid => $o) {
        $v = (array) ($o['v'] ?? array());
        $cell = function (string $mk) use ($v, $at): array {
            $cells = array_values((array) ($v[$at[$mk] ?? -1] ?? array()));
            return $cells && !in_array('', array_map('strval', $cells), true) ? $cells : array();
        };
        $now = array(
            'mw' => $cell('mw'),
            'ah' => utbi_live_line((array) ($o['b']['33'] ?? array()), 'Home', 'Away') ?: $cell('ah'),
            'ou' => utbi_live_line((array) ($o['b']['36'] ?? array()), 'Over', 'Under') ?: $cell('ou'),
            'btts' => $cell('btts'),
        );
        $was = $old['odds'][$fid] ?? array();
        $before = array();
        foreach ($now as $mk => $cells) {
            $same = !in_array($mk, array('ah', 'ou'), true) || !isset($was['v'][$mk][0]) || ($cells[0] ?? '') === $was['v'][$mk][0];
            foreach ($same ? $cells : array() as $i => $price) {
                $last = $was['v'][$mk][$i] ?? $price;
                $before[$mk][$i] = $last !== $price ? $last : ($was['p'][$mk][$i] ?? $price);
            }
        }
        $keep[$fid] = array('v' => $now, 'p' => $before);
    }
    $j['odds'] = $keep;
    unset($j['market_index']);
    return $j;
}
add_filter('utbi_feed_slim', 'utbi_feed_live', 5, 3);

function utbi_live_odds(): array
{
    static $memo = null;
    if ($memo !== null) {
        return $memo;
    }
    $memo = array();
    $feed = UTBI_API::get('odds/live.json');
    if (is_wp_error($feed)) {
        return $memo;
    }
    $j = $feed['json'];
    foreach (UTBI_API::rows($j['schema']['fixture_index'] ?? array(), $j['fixture_index'] ?? array()) as $f) {
        $o = (array) ($j['odds'][(string) $f['fid']] ?? array());
        if (empty($f['finished']) && array_filter(array_map('array_filter', (array) ($o['v'] ?? array())))) {
            $memo[(int) $f['fid']] = array('odds' => (array) $o['v'], 'prev' => (array) ($o['p'] ?? array()), 'locked' => !empty($f['blocked']) || !empty($f['stopped']));
        }
    }
    return $memo;
}
add_filter('utbi_feed_schema', fn () => '2');

function utbi_catalog(): array
{
    static $catalog = null;
    if ($catalog !== null) {
        return $catalog;
    }
    $feed = UTBI_API::get('leagues.json');
    $catalog = array();
    if (is_wp_error($feed)) {
        return $catalog;
    }
    foreach (UTBI_API::rows($feed['json']['_l'] ?? array(), $feed['json']['d'] ?? array()) as $r) {
        if (!empty($r['id'])) {
            $catalog[(int) $r['id']] = utbi_league_record($r);
        }
    }
    return $catalog;
}

const UTBI_VIET_TEAMS = array(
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
);

const UTBI_VIET_LEAGUES = array(
    667 => 'Giao hữu câu lạc bộ',
    1039 => 'Cúp quốc tế Ngoại hạng Anh',
);

function utbi_viet_team(string $name): string
{
    if (isset(UTBI_VIET_TEAMS[$name])) {
        return UTBI_VIET_TEAMS[$name];
    }
    return preg_match('/^(.+) (U\d\d)$/', $name, $m) && isset(UTBI_VIET_TEAMS[$m[1]]) ? $m[2] . ' ' . UTBI_VIET_TEAMS[$m[1]] : $name;
}

function utbi_league_record(array $r): array
{
    $id = (int) $r['id'];
    $name = (string) (($r['name_vi'] ?? '') ?: ($r['name'] ?? ''));
    return (isset(UTBI_VIET_LEAGUES[$id]) && $name !== '' ? array('slug' => utbi_slug($name)) : array()) + array(
        'id' => $id,
        'name' => UTBI_VIET_LEAGUES[$id] ?? ($name ?: 'Giải ' . $id),
        'short' => UTBI::FEATURED[$id][0] ?? UTBI_VIET_LEAGUES[$id] ?? $name,
        'name_en' => (string) ($r['name'] ?? ''),
        'type' => (string) ($r['type'] ?? ''),
        'logo' => $r['logo'] ?? $id,
        'country' => (string) ($r['country'] ?? ''),
        'country_vi' => (string) (($r['country_vi'] ?? '') ?: ($r['country'] ?? '')),
        'flag' => (string) ($r['flag'] ?? ''),
        'season' => isset($r['season']) ? (int) $r['season'] : 0,
        'cap' => (string) ($r['cap'] ?? ''),
    );
}

function utbi_league_seasons(array $league): array
{
    $out = array();
    foreach (explode('|', $league['cap'] ?? '') as $part) {
        [$key, $caps] = array_pad(explode(':', $part, 2), 2, '');
        if ($key !== '' && ctype_alnum($key)) {
            $out[2000 + (int) base_convert(strtolower($key), 36, 10)] = $caps;
        }
    }
    if (!empty($league['season'])) {
        $out += array((int) $league['season'] => '');
    }
    krsort($out);
    return $out;
}

function utbi_league(int $id): ?array
{
    return utbi_catalog()[$id] ?? null;
}

function utbi_featured(): array
{
    $out = array();
    foreach (UTBI::FEATURED as $id => [$short, $slug]) {
        $out[$id] = array('id' => $id, 'name' => $short, 'short' => $short, 'slug' => $slug, 'logo' => $id);
    }
    return $out;
}

function utbi_league_rank(array $league): string
{
    $pos = array_search($league['id'], array_keys(UTBI::FEATURED), true);
    $intl = $league['country'] === 'World' ? '0' : '1';
    return $pos !== false ? sprintf('0%03d', $pos) : '1' . $intl . remove_accents($league['country_vi'] . ' ' . $league['name']);
}

function utbi_match_feed(string $path)
{
    $feed = UTBI_API::get($path);
    if (is_wp_error($feed)) {
        return $feed;
    }
    $j = $feed['json'];
    $schema = $j['schema'] ?? array();
    $leagues = array();
    foreach ((array) ($j['leagues'] ?? array()) as $row) {
        $l = utbi_league_record(UTBI_API::row($schema['leagues'] ?? array(), $row));
        $leagues[$l['id']] = $l;
    }
    $teams = utbi_teams($schema['teams'] ?? array(), $j['teams'] ?? array());
    $matches = array();
    foreach (UTBI_API::rows($schema['matches'] ?? array(), $j['matches'] ?? array()) as $raw) {
        if ($m = utbi_match_row($raw, $teams)) {
            $matches[] = $m;
        }
    }
    return array(
        'matches' => $matches,
        'leagues' => $leagues,
        'stale' => $feed['stale'],
        'updated' => (int) ($j['meta']['updated_ts'] ?? $feed['fetched']),
    );
}

function utbi_teams(array $fields, $rows): array
{
    $teams = array();
    foreach ((array) $rows as $row) {
        $t = UTBI_API::row($fields, $row);
        if (!empty($t['id'])) {
            $t['name'] = utbi_viet_team((string) ($t['name'] ?? ''));
            $teams[(int) $t['id']] = $t;
        }
    }
    return $teams;
}

function utbi_teams_missing(array $rows, array $known, int $league, int $season): array
{
    foreach ($rows as $side) {
        foreach (array_merge(...array_values($side)) as $r) {
            if (empty($known[(int) ($r['h'] ?? 0)]['name']) || empty($known[(int) ($r['a'] ?? 0)]['name'])) {
                $feed = $season ? UTBI_API::get("leagues/$league/$season.json") : null;
                return is_array($feed) ? utbi_teams($feed['json']['schema']['teams'] ?? array('id', 'name'), $feed['json']['teams'] ?? array()) : array();
            }
        }
    }
    return array();
}

function utbi_match_row(array $r, array $teams): ?array
{
    if (empty($r['id']) || empty($r['ts'])) {
        return null;
    }
    $side = function ($id) use ($teams) {
        $t = $teams[(int) $id] ?? array();
        if (!$id || empty($t['name'])) {
            return array('id' => 0, 'name' => '?', 'logo' => '');
        }
        return array('id' => (int) $id, 'name' => (string) $t['name'], 'logo' => $t['logo'] ?? $id);
    };
    $venue = explode('|', (string) ($r['vid'] ?? ''), 2);
    return array(
        'id' => (int) $r['id'],
        'ts' => (int) $r['ts'],
        'league' => (int) ($r['lg'] ?? $r['lid'] ?? 0),
        'season' => (int) ($r['ss'] ?? 0),
        'round' => (string) ($r['rd'] ?? ''),
        'home' => $side($r['h'] ?? 0),
        'away' => $side($r['a'] ?? 0),
        'gh' => utbi_int($r['gh'] ?? null),
        'ga' => utbi_int($r['ga'] ?? null),
        'hth' => utbi_int($r['hth'] ?? null),
        'hta' => utbi_int($r['hta'] ?? null),
        'pnh' => utbi_int($r['pnh'] ?? null),
        'pna' => utbi_int($r['pna'] ?? null),
        'code' => strtoupper((string) ($r['sts'] ?? $r['st'] ?? 'NS')),
        'long' => (string) ($r['stl'] ?? ''),
        'el' => utbi_int($r['el'] ?? null),
        'ex' => utbi_int($r['ex'] ?? null),
        'venue' => trim($venue[0]),
        'city' => trim($venue[1] ?? ''),
        'referee' => (string) ($r['rf'] ?? ''),
        'hot' => !empty($r['hot']),
        'detail' => !isset($r['md']) || !empty($r['md']),
    );
}

function utbi_int($v): ?int
{
    return $v === null || $v === '' ? null : (int) $v;
}

const UTBI_MAX_MATCH_SPAN = 5 * HOUR_IN_SECONDS;

function utbi_state(array $m): string
{
    $playing = in_array($m['code'], UTBI::LIVE, true);
    return match (true) {
        $playing && $m['ts'] < time() - UTBI_MAX_MATCH_SPAN => 'unk',
        $m['code'] === 'HT' || $m['code'] === 'BT' => 'ht',
        $playing => 'live',
        in_array($m['code'], UTBI::DONE, true) => 'done',
        in_array($m['code'], UTBI::OFF, true) => 'off',
        $m['ts'] < time() - UTBI_MAX_MATCH_SPAN => 'unk',
        default => 'ns',
    };
}

function utbi_status_label(array $m): string
{
    $state = utbi_state($m);
    if ($state === 'unk') {
        return 'Chờ cập nhật';
    }
    if ($state === 'live' && in_array($m['code'], array('1H', '2H', 'ET', 'LIVE'), true) && $m['el'] !== null) {
        return $m['el'] . ($m['ex'] ? '+' . $m['ex'] : '') . "'";
    }
    return match ($m['code']) {
        'NS' => utbi_time($m['ts']),
        'TBD' => 'Chờ',
        'HT' => 'HT',
        'BT' => 'Nghỉ',
        'P' => 'Pen',
        'LIVE', '1H', '2H', 'ET' => 'Live',
        'INT' => 'Gián đoạn',
        'SUSP' => 'Tạm dừng',
        'FT' => 'KT',
        'AET' => 'Sau HP',
        'PEN' => 'Pen',
        'AWD' => 'Xử thắng',
        'WO' => 'Bỏ cuộc',
        'PST' => 'Hoãn',
        'CANC' => 'Hủy',
        'ABD' => 'Bỏ dở',
        default => utbi_time($m['ts']),
    };
}

function utbi_score(array $m): ?array
{
    $state = utbi_state($m);
    if ($state === 'unk' || (in_array($state, array('ns', 'off'), true) && $m['gh'] === null)) {
        return null;
    }
    return array((int) $m['gh'], (int) $m['ga']);
}

function utbi_score_payload(array $m): array
{
    $score = utbi_score($m);
    return array(
        's' => utbi_state($m),
        'l' => utbi_status_label($m),
        'h' => $score[0] ?? null,
        'a' => $score[1] ?? null,
        'ht' => $m['hth'] !== null && $m['code'] !== '1H' && utbi_state($m) !== 'ns' ? $m['hth'] . '-' . $m['hta'] : '',
    );
}

function utbi_group_by_league(array $matches, array $leagues): array
{
    $groups = array();
    foreach ($matches as $m) {
        $lid = $m['league'];
        if (!isset($groups[$lid])) {
            $league = $leagues[$lid] ?? utbi_league_record(array('id' => $lid));
            $groups[$lid] = array('league' => $league, 'matches' => array());
        }
        $groups[$lid]['matches'][] = $m;
    }
    uasort($groups, fn ($a, $b) => strcmp(utbi_league_rank($a['league']), utbi_league_rank($b['league'])));
    foreach ($groups as &$g) {
        usort($g['matches'], fn ($a, $b) => array($a['ts'], $a['id']) <=> array($b['ts'], $b['id']));
    }
    return $groups;
}

function utbi_count_states(array $matches): array
{
    $count = array('all' => count($matches), 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0);
    foreach ($matches as $m) {
        $s = utbi_state($m);
        if ($s !== 'unk') {
            $count[$s === 'ht' ? 'live' : ($s === 'off' ? 'done' : $s)]++;
        }
        $count['hot'] += $m['hot'] ? 1 : 0;
    }
    return $count;
}

function utbi_standing_rows(array $fields, $groups, array $teams): array
{
    $out = array();
    foreach ((array) $groups as $group) {
        $rows = array();
        foreach (UTBI_API::rows($fields, $group) as $r) {
            $t = $teams[(int) $r['tid']] ?? array();
            $r['team'] = array('id' => (int) $r['tid'], 'name' => (string) ($t['name'] ?? 'Đội ' . $r['tid']), 'logo' => $t['logo'] ?? $r['tid']);
            $r['zone'] = utbi_zone((string) ($r['desc'] ?? ''));
            $rows[] = $r;
        }
        if ($rows) {
            $out[] = array('name' => (string) ($rows[0]['grp'] ?? ''), 'rows' => $rows);
        }
    }
    return $out;
}

function utbi_zone(string $desc): array
{
    if ($desc === '') {
        return array('', '');
    }
    $rules = array(
        'relegation' => array('rel', 'Xuống hạng'),
        'champions league' => array('cl', 'Dự Champions League'),
        'europa league' => array('el', 'Dự Europa League'),
        'conference league' => array('ecl', 'Dự Conference League'),
        'play-off' => array('po', 'Đá play-off'),
        'playoff' => array('po', 'Đá play-off'),
        'promotion' => array('up', 'Thăng hạng / đi tiếp'),
    );
    foreach ($rules as $needle => $zone) {
        if (stripos($desc, $needle) !== false) {
            return $zone;
        }
    }
    return array('up', 'Suất đặc biệt');
}

function utbi_standings(int $id, int $season = 0)
{
    $feed = UTBI_API::get('standings/' . $id . '.json');
    if (is_wp_error($feed)) {
        return $feed;
    }
    $j = $feed['json'];
    $seasons = array_map('intval', array_keys((array) ($j['seasons'] ?? array())));
    rsort($seasons);
    if (!$seasons) {
        return new WP_Error('utbi_empty', 'Chưa có bảng xếp hạng.', array('status' => 404));
    }
    $season = in_array($season, $seasons, true) ? $season : $seasons[0];
    $meta = $j['meta'] ?? array();
    $league = utbi_league_record(array('id' => $id) + $meta);
    return array(
        'league' => $league,
        'season' => $season,
        'seasons' => $seasons,
        'groups' => utbi_standing_rows($j['schema']['standings'] ?? array(), $j['seasons'][(string) $season] ?? array(), utbi_teams($j['schema']['teams'] ?? array(), $j['teams'] ?? array())),
        'stale' => $feed['stale'],
    );
}

function utbi_standings_map(): array
{
    $feed = UTBI_API::get('standings/map.json');
    if (is_wp_error($feed)) {
        return array();
    }
    $out = array();
    foreach (UTBI_API::rows($feed['json']['_l'] ?? array(), $feed['json']['d'] ?? array()) as $r) {
        if (!empty($r['id'])) {
            $out[(int) $r['id']] = utbi_league_record($r);
        }
    }
    return $out;
}

function utbi_by_country(array $leagues): array
{
    $groups = array();
    foreach ($leagues as $l) {
        $key = $l['country'] === 'World' ? '0' : '1' . remove_accents($l['country_vi']);
        $groups[$key] ??= array('country' => $l['country_vi'] ?: 'Khác', 'flag' => $l['flag'], 'leagues' => array());
        $groups[$key]['leagues'][] = $l;
    }
    ksort($groups);
    return array_values($groups);
}

function utbi_season(int $id, int $year = 0)
{
    $league = utbi_league($id);
    if (!$league) {
        return new WP_Error('utbi_league', 'Không tìm thấy giải đấu.', array('status' => 404));
    }
    $picked = $year && isset(utbi_league_seasons($league)[$year]);
    $feed = UTBI_API::get('leagues/' . $id . '/' . ($picked ? $year : $league['season']) . '.json');
    $older = array_filter(array_keys(utbi_league_seasons($league)), fn ($y) => $y < $league['season'] - 1);
    foreach ($picked ? array() : array_slice(array_merge(array($league['season'] - 1), $older), 0, 3) as $y) {
        if (!is_wp_error($feed) || $feed->get_error_data()['status'] !== 404) {
            break;
        }
        $feed = UTBI_API::get('leagues/' . $id . '/' . $y . '.json');
    }
    if (is_wp_error($feed)) {
        return $feed;
    }
    $j = $feed['json'];
    $s = $j['schema'] ?? array();
    $teams = utbi_teams($s['teams'] ?? array(), $j['teams'] ?? array());
    $fixtures = array();
    foreach (UTBI_API::rows($s['fixtures'] ?? array(), $j['fixtures'] ?? array()) as $raw) {
        if ($m = utbi_match_row($raw, $teams)) {
            $fixtures[] = $m;
        }
    }
    usort($fixtures, fn ($a, $b) => array($a['ts'], $a['id']) <=> array($b['ts'], $b['id']));
    $meta = $j['meta'] ?? array();
    $year = (int) ($meta['season'] ?? $league['season']);
    $table = utbi_standing_rows(utbi_fields($s['standings'] ?? null, UTBI::STANDING_FIELDS), $j['standings'] ?? array(), $teams);
    return array(
        'league' => $league,
        'season' => $year,
        'start' => (string) ($meta['start'] ?? ''),
        'end' => (string) ($meta['end'] ?? ''),
        'rounds' => array_values(array_filter((array) ($j['rounds'] ?? array()), 'is_string')),
        'fixtures' => $fixtures,
        'teams' => $teams,
        'standings' => $table,
        'scorers' => UTBI_API::rows($s['topscorers'] ?? array(), $j['topscorers'] ?? array()),
        'stale' => $feed['stale'],
    );
}

function utbi_scorers_note(array $scorers, array $groups): string
{
    $seen = $scorers ? max(array_map(fn ($p) => (int) $p['apps'], $scorers)) : 0;
    $played = max(array(0, ...array_map(fn ($g) => $g['rows'] ? max(array_map('intval', array_column($g['rows'], 'pl'))) : 0, array_values($groups))));
    return $seen && $played > $seen + 2
        ? '<p class="utbi-compartment-annotation">' . esc_html("Nguồn mới chốt số bàn của cầu thủ sau $seen trận, các đội đã đá tới $played trận. Số bàn hiện tại có thể cao hơn.") . '</p>'
        : '';
}

function utbi_season_table(array $season): array
{
    $dedicated = utbi_standings($season['league']['id'], $season['season']);
    if (is_wp_error($dedicated) || $dedicated['season'] !== $season['season'] || !$dedicated['groups']) {
        return $season['standings'];
    }
    $played = fn (array $groups) => array_sum(array_map(fn ($g) => array_sum(array_column($g['rows'], 'pl')), $groups));
    return $played($dedicated['groups']) >= $played($season['standings']) ? $dedicated['groups'] : $season['standings'];
}

function utbi_round(string $round): string
{
    $round = trim($round);
    if (preg_match('~^(.+?)\s*-\s*(\d+)$~', $round, $m)) {
        if (preg_match('~^regular season$~i', $m[1])) {
            return 'Vòng ' . $m[2];
        }
        return utbi_round_stage($m[1]) . ' · Lượt ' . $m[2];
    }
    return utbi_round_stage($round);
}

function utbi_round_stage(string $stage): string
{
    $map = array(
        '~^Regular Season$~i' => 'Vòng đấu',
        '~^League (?:Stage|Phase)$~i' => 'Vòng phân hạng',
        '~^Group Stage$~i' => 'Vòng bảng',
        '~^Group ([A-Z0-9]+)$~' => 'Bảng $1',
        '~^Qualification$~i' => 'Vòng loại',
        '~^Qualifying$~i' => 'Vòng loại',
        '~^Preliminary(?: Round)?$~i' => 'Vòng sơ loại',
        '~^(\d+)(?:st|nd|rd|th) Preliminary Round$~i' => 'Vòng sơ loại $1',
        '~^(\d+)(?:st|nd|rd|th) Qualifying Round$~i' => 'Vòng loại $1',
        '~^(\d+)(?:st|nd|rd|th) Round$~i' => 'Vòng $1',
        '~^Round of 128$~i' => 'Vòng 1/64',
        '~^Round of 64$~i' => 'Vòng 1/32',
        '~^Round of 32$~i' => 'Vòng 1/16',
        '~^Round of 16$~i' => 'Vòng 1/8',
        '~^(\d+)(?:st|nd|rd|th) Finals$~i' => 'Vòng 1/$1',
        '~^Quarter-?finals?$~i' => 'Tứ kết',
        '~^Semi-?finals?$~i' => 'Bán kết',
        '~^(?:3rd|Third) Place(?: Final| Play-?off)?$~i' => 'Tranh hạng ba',
        '~^Final$~i' => 'Chung kết',
        '~^Final Series(?: Play-?offs)?$~i' => 'Vòng chung kết',
        '~^Knockout Round Play-?offs$~i' => 'Play-off loại trực tiếp',
        '~^Play-?offs?$~i' => 'Play-off',
        '~^Promotion Play-?offs?$~i' => 'Play-off thăng hạng',
        '~^Relegation Play-?offs?$~i' => 'Play-off trụ hạng',
        '~^Relegation Round$~i' => 'Vòng trụ hạng',
        '~^Championship Round$~i' => 'Vòng tranh vô địch',
        '~^Promotion Group$~i' => 'Nhóm thăng hạng',
        '~^Relegation Group$~i' => 'Nhóm trụ hạng',
    );
    foreach ($map as $pattern => $label) {
        if (preg_match($pattern, $stage)) {
            return (string) preg_replace($pattern, $label, $stage);
        }
    }
    return $stage;
}

function utbi_match_detail(int $league_id, int $match_id)
{
    $feed = UTBI_API::get('match/' . $league_id . '/' . $match_id . '.json');
    if (is_wp_error($feed)) {
        return $feed;
    }
    $j = $feed['json'];
    $s = $j['schema'] ?? array();
    $teams = utbi_teams($s['teams'] ?? array(), $j['teams'] ?? array());
    $info = UTBI_API::row($s['info'] ?? array(), $j['info'] ?? array());
    $m = utbi_match_row($info, $teams);
    if (!$m || $m['id'] !== $match_id || $m['league'] !== $league_id) {
        return new WP_Error('utbi_match', 'Dữ liệu trận không khớp.', array('status' => 404));
    }
    $league = UTBI_API::row($s['league'] ?? array(), $j['league'] ?? array());
    $m['league_info'] = utbi_league_record($league + array('id' => $league_id));
    $venue = UTBI_API::row($s['venue'] ?? array(), $j['venue'] ?? array());
    $m['venue_id'] = (int) ($venue['id'] ?? 0);

    $mini = fn (array $block) => utbi_feed_block($block, $teams);
    $h2h = $mini((array) ($j['h2h'] ?? array()));
    $standings = (array) ($j['standings_mini'] ?? array());
    $table = array();
    if ($standings) {
        $table = utbi_standing_rows(utbi_fields($standings['schema'] ?? null, UTBI::STANDING_FIELDS), array($standings['table'] ?? array()), $teams + utbi_teams(array('id', 'name', 'logo'), $standings['teams'] ?? array()));
    }
    $dict = $teams + utbi_teams(array('id', 'name', 'logo'), $standings['teams'] ?? array()) + utbi_teams(array('id', 'name', 'logo'), $j['h2h']['teams'] ?? array());
    $context = array();
    $tc = (array) ($j['team_context'] ?? array());
    $tc_fields = (array) ($tc['schema']['fixtures'] ?? array());
    $rows = array();
    foreach (array('home', 'away') as $sd) {
        foreach (array('recent', 'next') as $k) {
            $rows[$sd][$k] = UTBI_API::rows($tc_fields, (array) ($tc[$sd][$k] ?? array()));
        }
    }
    $dict += utbi_teams_missing($rows, $dict, $league_id, (int) $m['season']);
    foreach (array('home', 'away') as $sd) {
        foreach (array('recent', 'next') as $k) {
            $context[$sd][$k] = array_values(array_filter(array_map(fn ($r) => utbi_match_row($r, $dict), $rows[$sd][$k])));
        }
    }
    $main = utbi_main_odds((array) ($j['main_odds'] ?? array()));
    $books = utbi_odds_compare((array) ($j['odds'] ?? array()), $main['book'] ?? '');
    $live = utbi_state($m) !== 'done' && time() >= (int) $m['ts'] - 15 * MINUTE_IN_SECONDS ? (utbi_live_odds()[(int) $m['id']] ?? null) : null;
    if ($live) {
        $main = array('book' => '', 'live' => true, 'open' => $live['prev']);
        foreach (array('mw', 'ah', 'ou', 'oe', 'btts', 'h1_mw', 'h1_ah', 'h1_ou', 'cs') as $k) {
            $main[$k] = (array) ($live['odds'][$k] ?? array());
        }
    } elseif ($main) {
        $own = current(array_filter($books, fn ($b) => $b['book'] === $main['book'])) ?: array();
        foreach (array('ah', 'ou', 'h1_ah', 'h1_ou') as $k) {
            $row = $own[$k] ?? array();
            $main[$k] = $row ? array($row[0], $row[1][0], $row[2][0]) : array_slice(utbi_market_line($books, $k), 0, 3);
            $main['open'][$k] = $row && $row[1][1] !== '' && $row[2][1] !== '' ? array($row[0], $row[1][1], $row[2][1]) : array();
        }
    }
    return (array) apply_filters('utbi_match_detail', array(
        'match' => $m,
        'context' => $context,
        'events' => UTBI_API::rows($s['events'] ?? array(), $j['events'] ?? array()),
        'stats' => UTBI_API::rows($j['stats_summary']['schema']['summary'] ?? array('type', 'home', 'away'), $j['stats_summary']['summary'] ?? array()),
        'lineups' => UTBI_API::rows($s['lineups'] ?? array(), $j['lineups'] ?? array()),
        'xi' => UTBI_API::rows($s['xi'] ?? array(), $j['xi'] ?? array()),
        'subs' => UTBI_API::rows($s['subs'] ?? array(), $j['subs'] ?? array()),
        'players' => UTBI_API::rows($s['players'] ?? array(), $j['players'] ?? array()),
        'prediction' => is_array($j['prediction'] ?? null) ? $j['prediction'] : array(),
        'h2h' => $h2h,
        'table' => $table[0]['rows'] ?? array(),
        'odds' => $main,
        'books' => $books,
        'form' => array('home' => (string) ($j['team_context']['home']['form'] ?? ''), 'away' => (string) ($j['team_context']['away']['form'] ?? '')),
        'stale' => $feed['stale'],
    ), $j);
}

function utbi_feed_block(array $block, array $teams): array
{
    $fields = utbi_fields($block['schema'] ?? null, UTBI::FIXTURE_FIELDS);
    $teams += utbi_teams(array('id', 'name', 'logo'), $block['teams'] ?? array());
    $out = array();
    foreach (UTBI_API::rows($fields, $block['matches'] ?? array()) as $raw) {
        if ($m = utbi_match_row($raw, $teams)) {
            $out[] = $m;
        }
    }
    usort($out, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    return $out;
}

function utbi_main_odds(array $block): array
{
    $fields = $block['schema']['main_odds'] ?? array();
    $row = UTBI_API::row($fields, $block['row'] ?? array());
    if (!$row || empty($row['mw'])) {
        return array();
    }
    $books = array();
    foreach ((array) ($block['bookmakers'] ?? array()) as $b) {
        $books[(int) $b[0]] = (string) $b[1];
    }
    $open = UTBI_API::row((array) ($block['schema']['src'] ?? array()), $row['open'] ?? array());
    $out = array('book' => $books[(int) ($row['bk'] ?? 0)] ?? '', 'open' => array());
    foreach (array('mw', 'ah', 'ou', 'oe', 'btts', 'h1_mw', 'h1_ah', 'h1_ou', 'cs') as $k) {
        $out[$k] = (array) ($row[$k] ?? array());
        $out['open'][$k] = (array) ($open[$k] ?? array());
    }
    return $out;
}

function utbi_sidebar(): array
{
    static $out = null;
    if ($out !== null) {
        return $out;
    }
    $feed = UTBI_API::get('sidebar.json');
    if (is_wp_error($feed)) {
        return $out = array();
    }
    $j = $feed['json'];
    $s = $j['schema'] ?? array();
    $names = array();
    foreach ((array) ($j['leagues'] ?? array()) as $row) {
        $names[(int) $row[0]] = (string) $row[1];
    }
    $table = array();
    $closed = array();
    foreach (UTBI_API::rows($s['bxh'] ?? array(), $j['bxh'] ?? array()) as $r) {
        $lid = (int) $r['lid'];
        if (isset($closed[$lid]) || (isset($table[$lid]) && (int) $r['rk'] <= (int) end($table[$lid])['rk'])) {
            $closed[$lid] = true;
            continue;
        }
        $r['team'] = utbi_viet_team((string) $r['team']);
        $table[$lid][] = $r;
    }
    $order = array_keys(UTBI::FEATURED);
    $named = fn ($m) => array('h' => utbi_viet_team((string) $m['h']), 'a' => utbi_viet_team((string) $m['a'])) + $m;
    $upcoming = array_map($named, UTBI_API::rows($s['ltd'] ?? array(), $j['ltd'] ?? array()));
    usort($upcoming, fn ($a, $b) => (int) $a['ts'] <=> (int) $b['ts']);
    return $out = array(
        'names' => $names,
        'upcoming' => $upcoming,
        'results' => array_map($named, UTBI_API::rows($s['kq'] ?? array(), $j['kq'] ?? array())),
        'tables' => array_intersect_key(array_replace(array_flip($order), $table), $table, array_flip($order)),
    );
}

function utbi_odds(string $ymd)
{
    $feed = UTBI_API::get('odds/' . $ymd . '.json');
    if (is_wp_error($feed)) {
        return $feed;
    }
    $j = $feed['json'];
    $s = $j['schema'] ?? array();
    $leagues = array();
    foreach ((array) ($j['leagues'] ?? array()) as $row) {
        $l = utbi_league_record(UTBI_API::row($s['leagues'] ?? array(), $row));
        $leagues[$l['id']] = $l;
    }
    $teams = utbi_teams($s['teams'] ?? array(), $j['teams'] ?? array());
    $markets = (array) ($s['odds']['v'] ?? array());
    $matches = array();
    foreach (UTBI_API::rows($s['fixture_index'] ?? array(), $j['fixture_index'] ?? array()) as $f) {
        $odds = $j['odds'][(string) $f['fid']] ?? null;
        if (!is_array($odds) || !isset($odds['v'])) {
            continue;
        }
        $v = UTBI_API::row($markets, $odds['v']);
        $o = UTBI_API::row((array) ($s['odds']['o'] ?? $markets), $odds['o'] ?? array());
        $m = utbi_match_row(array('id' => $f['fid'], 'ts' => $f['ts'], 'lg' => $f['lg'], 'ss' => $f['ss'], 'h' => $f['h'], 'a' => $f['a'], 'sts' => 'NS'), $teams);
        foreach ((array) apply_filters('utbi_feed_odds_markets', array('mw', 'ah', 'ou'), 'v') as $k) {
            $m['odds'][$k] = (array) ($v[$k] ?? array());
            $m['open'][$k] = (array) ($o[$k] ?? array());
        }
        $live = time() >= (int) $f['ts'] - 15 * MINUTE_IN_SECONDS && time() <= (int) $f['ts'] + 4 * HOUR_IN_SECONDS ? (utbi_live_odds()[(int) $f['fid']] ?? null) : null;
        $m = (array) apply_filters('utbi_odds_match', $m, $odds, $markets);
        if ($live) {
            $m['live'] = true;
            $m['pre'] = $m['odds'];
            $m['odds'] = array_intersect_key($live['odds'], $m['odds']) + array_fill_keys(array_keys($m['odds']), array());
            $m['open'] = array_intersect_key($live['prev'], $m['odds']) + array_fill_keys(array_keys($m['odds']), array());
        }
        $matches[] = $m;
    }
    return array('groups' => utbi_group_by_league($matches, $leagues), 'total' => count($matches), 'stale' => $feed['stale']);
}

function utbi_season_stats(array $fixtures): array
{
    $blank = fn (array $t) => array('team' => $t, 'pl' => 0, 'w' => 0, 'd' => 0, 'l' => 0, 'gf' => 0, 'ga' => 0, 'cs' => 0, 'fts' => 0, 'form' => '');
    $home = $away = $all = array();
    $sum = array('played' => 0, 'total' => count($fixtures), 'goals' => 0, 'home' => 0, 'draw' => 0, 'away' => 0, 'btts' => 0, 'over' => 0, 'clean' => 0);
    $done = array();
    $add = function (array &$bucket, array $team, int $for, int $against) use ($blank): void {
        $r = $bucket[$team['id']] ?? $blank($team);
        $r['pl']++;
        $r['gf'] += $for;
        $r['ga'] += $against;
        $r[$for > $against ? 'w' : ($for < $against ? 'l' : 'd')]++;
        $r['form'] = substr($r['form'] . ($for > $against ? 'W' : ($for < $against ? 'L' : 'D')), -5);
        $r['cs'] += $against === 0 ? 1 : 0;
        $r['fts'] += $for === 0 ? 1 : 0;
        $bucket[$team['id']] = $r;
    };
    foreach ($fixtures as $m) {
        if (utbi_state($m) !== 'done' || $m['gh'] === null || $m['ga'] === null) {
            continue;
        }
        $done[] = $m;
        [$h, $a] = array((int) $m['gh'], (int) $m['ga']);
        $sum['played']++;
        $sum['goals'] += $h + $a;
        $sum[$h > $a ? 'home' : ($h < $a ? 'away' : 'draw')]++;
        $sum['btts'] += $h > 0 && $a > 0 ? 1 : 0;
        $sum['over'] += $h + $a > 2 ? 1 : 0;
        $sum['clean'] += ($h === 0 ? 1 : 0) + ($a === 0 ? 1 : 0);
        $add($home, $m['home'], $h, $a);
        $add($all, $m['home'], $h, $a);
        $add($away, $m['away'], $a, $h);
        $add($all, $m['away'], $a, $h);
    }
    $table = function (array $rows): array {
        foreach ($rows as &$r) {
            $r['gd'] = $r['gf'] - $r['ga'];
            $r['pts'] = $r['w'] * 3 + $r['d'];
        }
        unset($r);
        usort($rows, fn ($a, $b) => array($b['pts'], $b['gd'], $b['gf'], $a['team']['name']) <=> array($a['pts'], $a['gd'], $a['gf'], $b['team']['name']));
        foreach ($rows as $i => &$r) {
            $r += array('rk' => $i + 1, 'zone' => array('', ''));
        }
        return $rows;
    };
    $all = array_values($all);
    $top = function (string $key, bool $asc = false) use ($all): array {
        $rows = $all;
        usort($rows, fn ($a, $b) => $asc ? array($a[$key], $b['pl']) <=> array($b[$key], $a['pl']) : array($b[$key], $a['pl']) <=> array($a[$key], $b['pl']));
        return array_slice($rows, 0, 5);
    };
    $records = function (callable $score) use ($done): array {
        $rows = $done;
        usort($rows, fn ($a, $b) => $score($b) <=> $score($a) ?: $b['ts'] <=> $a['ts']);
        return array_slice($rows, 0, 5);
    };
    return array(
        'sum' => $sum,
        'home' => $table(array_values($home)),
        'away' => $table(array_values($away)),
        'leaders' => array(
            'attack' => array('Hàng công mạnh nhất', 'bàn', 'gf', $top('gf')),
            'defense' => array('Hàng thủ tốt nhất', 'bàn thua', 'ga', $top('ga', true)),
            'wins' => array('Thắng nhiều nhất', 'trận thắng', 'w', $top('w')),
            'clean' => array('Giữ sạch lưới', 'trận', 'cs', $top('cs')),
        ),
        'biggest' => $records(fn ($m) => array(abs($m['gh'] - $m['ga']), $m['gh'] + $m['ga'])),
        'highest' => $records(fn ($m) => array($m['gh'] + $m['ga'], abs($m['gh'] - $m['ga']))),
    );
}

function utbi_scores_json(string $path, string $scope): string
{
    $file = utbi_store_dir('scores') . '/' . sanitize_file_name($scope) . '.json';
    [$at, $fresh] = UTBI_API::stamp($path);
    $saved = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
    if (is_array($saved) && isset($saved['src'], $saved['m']) && $saved['src'] === $at && $at && ($fresh || filemtime($file) > time() - 15)) {
        return (string) wp_json_encode($saved['m']);
    }
    $feed = utbi_match_feed($path);
    if (is_wp_error($feed)) {
        return is_array($saved) && isset($saved['m']) ? (string) wp_json_encode($saved['m']) : '{}';
    }
    $out = array();
    foreach ($feed['matches'] as $m) {
        $out[(string) $m['id']] = utbi_score_payload($m);
    }
    unset($feed);
    $src = UTBI_API::stamp($path)[0];
    $tmp = $file . '.' . wp_generate_password(6, false) . '.tmp';
    if (@file_put_contents($tmp, wp_json_encode(array('src' => $src, 'm' => (object) $out))) !== false) {
        @rename($tmp, $file);
    }
    return (string) wp_json_encode((object) $out);
}

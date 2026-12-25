<?php
defined('ABSPATH') || exit;

const S105_MATCH = array('id', 'ts', 'dt', 'tm', 'p1', 'p2', 'rf', 'lg', 'ss', 'rd', 'std', 'h', 'a', 'hw', 'aw', 'gh', 'ga', 'hth', 'hta', 'fth', 'fta', 'eth', 'eta', 'pnh', 'pna', 'stl', 'sts', 'el', 'ex', 'vid', 'hs', 'hot', 'hr', 'od', 'md');
const S105_MINI = array('id', 'ts', 'dt', 'tm', 'lg', 'ss', 'h', 'a', 'gh', 'ga', 'stl', 'sts', 'res');
const S105_RANK = array('rk', 'tid', 'pl', 'w', 'd', 'l', 'gf', 'ga', 'gd', 'pts', 'form', 'st', 'desc', 'grp');

function s105_fb_path(string $kind, string $day): string
{
    return 'football/' . $kind . '/' . str_replace('-', '', $day) . '.json';
}

function s105_fb_status(string $code, int $ts, $minute, $extra): array
{
    $old = $ts && $ts < time() - 4 * HOUR_IN_SECONDS;
    $live = array('1H' => '', '2H' => '', 'LIVE' => '', 'HT' => 'Nghỉ giữa hiệp', 'ET' => 'Hiệp phụ', 'BT' => 'Nghỉ hiệp phụ', 'P' => 'Luân lưu', 'INT' => 'Tạm dừng', 'SUSP' => 'Tạm dừng');
    if (isset($live[$code])) {
        $text = $live[$code] ?: ((int) $minute ? (int) $minute . ((int) $extra ? '+' . (int) $extra : '') . "'" : 'Đang đá');
        return $old ? array('unk', 'Nguồn chưa chốt') : array('live', $text);
    }
    return match ($code) {
        'FT' => array('ft', 'Kết thúc'),
        'AET' => array('ft', 'Sau hiệp phụ'),
        'PEN' => array('ft', 'Luân lưu'),
        'AWD', 'WO' => array('ft', 'Xử thua'),
        'PST' => array('off', 'Hoãn'),
        'CANC' => array('off', 'Huỷ'),
        'ABD' => array('off', 'Bỏ dở'),
        'TBD' => array('ns', 'Chưa xếp giờ'),
        default => $old ? array('unk', 'Nguồn chưa chốt') : array('ns', ''),
    };
}

const S105_NAMES = array(
    'Da Nang' => 'Đà Nẵng', 'Ha Noi' => 'Hà Nội', 'Hai Phong' => 'Hải Phòng', 'Ho Chi Minh' => 'TP. Hồ Chí Minh', 'Hoang Anh Gia Lai' => 'Hoàng Anh Gia Lai', 'Nam Dinh' => 'Nam Định', 'Song Lam Nghe An' => 'Sông Lam Nghệ An', 'Phu Dong' => 'Phù Đổng',
    'Binh Duong' => 'Bình Dương', 'Sanna Khanh Hoa' => 'Khánh Hoà', 'Than Quang Ninh' => 'Than Quảng Ninh', 'Binh Dinh' => 'Bình Định', 'Dong Thap' => 'Đồng Tháp', 'Pho Hien' => 'Phố Hiến', 'Xuan Thien Phu Tho' => 'Xuân Thiện Phú Thọ', 'Hung Yen' => 'Hưng Yên', 'Lam Dong' => 'Lâm Đồng', 'Thai Nguyen' => 'Thái Nguyên', 'Quang Nam' => 'Quảng Nam',
    'Vietnam' => 'Việt Nam', 'Thailand' => 'Thái Lan', 'Cambodia' => 'Campuchia', 'Laos' => 'Lào', 'Timor-Leste' => 'Đông Timor', 'China' => 'Trung Quốc', 'China PR' => 'Trung Quốc', 'Japan' => 'Nhật Bản', 'South Korea' => 'Hàn Quốc', 'Korea Republic' => 'Hàn Quốc', 'North Korea' => 'Triều Tiên', 'Korea DPR' => 'Triều Tiên', 'India' => 'Ấn Độ', 'Saudi Arabia' => 'Ả Rập Xê Út', 'Australia' => 'Úc',
    'England' => 'Anh', 'Spain' => 'Tây Ban Nha', 'Italy' => 'Ý', 'Germany' => 'Đức', 'France' => 'Pháp', 'Portugal' => 'Bồ Đào Nha', 'Netherlands' => 'Hà Lan', 'Belgium' => 'Bỉ', 'Denmark' => 'Đan Mạch', 'Sweden' => 'Thuỵ Điển', 'Norway' => 'Na Uy', 'Finland' => 'Phần Lan', 'Switzerland' => 'Thuỵ Sĩ', 'Austria' => 'Áo', 'Poland' => 'Ba Lan', 'Greece' => 'Hy Lạp', 'Russia' => 'Nga', 'Czechia' => 'Séc', 'Türkiye' => 'Thổ Nhĩ Kỳ', 'Turkey' => 'Thổ Nhĩ Kỳ', 'Rep. Of Ireland' => 'Ireland', 'Republic of Ireland' => 'Ireland', 'Northern Ireland' => 'Bắc Ireland', 'FYR Macedonia' => 'Bắc Macedonia', 'North Macedonia' => 'Bắc Macedonia',
    'USA' => 'Mỹ', 'United States' => 'Mỹ', 'Egypt' => 'Ai Cập', 'Morocco' => 'Ma Rốc', 'South Africa' => 'Nam Phi', 'Ivory Coast' => 'Bờ Biển Ngà', 'Cape Verde Islands' => 'Cabo Verde', 'New Zealand' => 'New Zealand', 'UAE' => 'UAE', 'United Arab Emirates' => 'UAE',
    'Czech Republic' => 'Séc', 'Cyprus' => 'Síp', 'Bosnia & Herzegovina' => 'Bosnia và Herzegovina', 'Faroe Islands' => 'Quần đảo Faroe', 'Chinese Taipei' => 'Đài Bắc Trung Hoa', 'Hong Kong' => 'Hồng Kông', 'Macau' => 'Ma Cao', 'Mongolia' => 'Mông Cổ', 'Dominican Republic' => 'Cộng hoà Dominica', 'South Sudan' => 'Nam Sudan', 'Congo DR' => 'CHDC Congo', 'Central African Republic' => 'Cộng hoà Trung Phi', 'Equatorial Guinea' => 'Guinea Xích Đạo',
);

function s105_team_name(string $name): string
{
    if (isset(S105_NAMES[$name])) {
        return S105_NAMES[$name];
    }
    $name = preg_replace('/ W (U\d\d)$/', ' $1 W', $name);
    if (preg_match('/^(.+?)(?: (U\d\d))?( W)?$/', $name, $m) && isset(S105_NAMES[$m[1]]) && !empty($m[2] . ($m[3] ?? ''))) {
        return ltrim(($m[2] ?? '') . (!empty($m[3]) ? (empty($m[2]) ? 'Nữ ' : ' nữ ') : ' ') . S105_NAMES[$m[1]]);
    }
    return preg_replace('/ W$/', ' nữ', $name);
}

function s105_fb_team(array $teams, $id, int $league = 0): array
{
    $row = $teams[$id] ?? array($id, 'Đội ' . $id, '');
    $name = s105_team_name((string) ($row[1] ?? ''));
    $logo = (string) ($row[6] ?? $row[2] ?? '');
    return array('id' => (int) $id, 'name' => $name, 'logo' => $logo !== '' ? s105_image('teams', $logo) : '', 'url' => $league ? s105_url('team', array($league, (int) $id, $name)) : '');
}

function s105_fb_league_name(string $name, string $country): string
{
    $words = array('Cup' => 'Cúp', 'Super Cup' => 'Siêu cúp', 'League Cup' => 'Cúp Liên đoàn');
    return isset($words[$name]) && $country !== '' ? $words[$name] . ' ' . $country : $name;
}

function s105_fb_league_of(array $row): array
{
    $row += array('', '', '', '', '', '', '');
    $id = (int) $row[0];
    $name = array(667 => 'Giao hữu câu lạc bộ', 1039 => 'Cúp quốc tế Ngoại hạng Anh')[$id] ?? s105_fb_league_name((string) ($row[5] ?: $row[1]), (string) ($row[6] ?: $row[2]));
    return array('id' => $id, 'name' => $name, 'country' => (string) ($row[6] ?: $row[2]), 'flag' => (string) $row[4], 'logo' => $row[3] !== '' ? s105_image('leagues', (string) $row[3]) : '', 'url' => $id ? s105_url('league', array($id, $name)) : '');
}

function s105_fb_round(string $round): string
{
    $words = array(
        'Regular Season' => 'Vòng', 'Regular season' => 'Vòng', 'League Stage' => 'Vòng phân hạng lượt', 'League Phase' => 'Vòng phân hạng lượt', 'Group Stage' => 'Vòng bảng lượt', 'Round of 16' => 'Vòng 1/8', 'Round of 32' => 'Vòng 1/16',
        'Round of 64' => 'Vòng 1/32', 'Round of 128' => 'Vòng 1/64', '8th Finals' => 'Vòng 1/8', '16th Finals' => 'Vòng 1/16', 'Quarter-finals' => 'Tứ kết', 'Quarter-final' => 'Tứ kết', 'Semi-finals' => 'Bán kết', 'Semi-final' => 'Bán kết',
        '3rd Place Final' => 'Tranh hạng ba', 'Final' => 'Chung kết', 'Play-offs' => 'Play-off', 'Play Offs' => 'Play-off', 'Relegation Round' => 'Nhóm trụ hạng', 'Relegation Group' => 'Nhóm trụ hạng', 'Championship Round' => 'Nhóm tranh vô địch',
        'Championship Group' => 'Nhóm tranh vô địch', 'Apertura' => 'Apertura vòng', 'Clausura' => 'Clausura vòng', 'Club Friendlies' => 'Giao hữu câu lạc bộ', 'Friendlies Clubs' => 'Giao hữu câu lạc bộ', 'Friendlies Women' => 'Giao hữu nữ',
        'Friendly International Women' => 'Giao hữu quốc tế nữ', 'Friendly International' => 'Giao hữu quốc tế', 'Friendlies' => 'Giao hữu', 'Preliminary Round' => 'Vòng sơ loại', 'Qualifying Round' => 'vòng loại',
    );
    $round = preg_replace(array('/\b(\d+)(?:st|nd|rd|th) Qualifying Round/', '/\b(\d+)(?:st|nd|rd|th) Round/', '/\bGroup (\w{1,2}) - (\d+)$/', '/\bGroup (\d+|[A-Z])$/', '/\b(Apertura|Clausura) - (?=\D)/'), array('Vòng loại $1', 'Vòng $1', 'Bảng $1 lượt $2', 'Bảng $1', '$1, '), $round);
    $round = str_replace(array('Apertura,', 'Clausura,'), array('Lượt Apertura,', 'Lượt Clausura,'), $round);
    $round = preg_match('/^Lượt (?:Apertura|Clausura),/', $round) ? strtr($round, array_diff_key($words, array('Apertura' => 1, 'Clausura' => 1))) : strtr($round, $words);
    return trim(str_replace(' - ', ' ', $round));
}

function s105_fb_event(array $m, array $teams, array $league): array
{
    [$state, $label] = s105_fb_status((string) $m['sts'], (int) $m['ts'], $m['el'] ?? '', $m['ex'] ?? '');
    $lid = (int) $league['id'];
    $home = s105_fb_team($teams, $m['h'], $lid);
    $away = s105_fb_team($teams, $m['a'], $lid);
    $note = '';
    if (($m['pnh'] ?? '') !== '' && ($m['pna'] ?? '') !== '') {
        $note = 'Luân lưu ' . $m['pnh'] . '-' . $m['pna'];
    } elseif (($m['hth'] ?? '') !== '' && ($m['hta'] ?? '') !== '' && $state !== 'ns') {
        $note = 'Hiệp 1: ' . $m['hth'] . '-' . $m['hta'];
    }
    $raw = (string) ($m['rd'] ?? '');
    return s105_event(array(
        'phase' => str_starts_with($raw, 'Regular Season') ? 'main' : (preg_match('/final|play.?offs?|relegation|promotion/i', $raw) ? 'extra' : ''), 'given' => in_array($m['sts'], array('AWD', 'WO'), true),
        'id' => (int) $m['id'], 'ts' => (int) $m['ts'], 'state' => $state, 'label' => $label, 'league' => $league, 'hot' => (int) ($m['hs'] ?? 0), 'season' => (int) ($m['ss'] ?? 0),
        'round' => s105_fb_round((string) ($m['rd'] ?? '')), 'venue' => trim((string) preg_replace('/\s+/', ' ', strtr((string) ($m['vid'] ?? ''), array('|' => ', ', '（' => ' (', '）' => ')'))), ', '), 'note' => $note, 'half' => array($m['hth'] ?? '', $m['hta'] ?? ''),
        'home' => $home + array('score' => $state === 'unk' ? '' : $m['gh'], 'win' => (string) ($m['hw'] ?? '') === '1'),
        'away' => $away + array('score' => $state === 'unk' ? '' : $m['ga'], 'win' => (string) ($m['aw'] ?? '') === '1'),
        'url' => (int) $m['ts'] < s105_day_ts(s105_day(8)) && (int) $m['ts'] > s105_day_ts(s105_day(-180)) ? s105_url('match', array($lid, (int) $m['id'], $home['name'] . ' vs ' . $away['name'])) : '',
    ));
}

function s105_fb_events(array $feed): array
{
    $data = $feed['data'];
    $events = array();
    $leagues = array_map('s105_fb_league_of', (array) ($data['leagues'] ?? array()));
    foreach (s105_rows($data['schema']['matches'] ?? S105_MATCH, $data['matches'] ?? array()) as $m) {
        $events[] = s105_fb_event($m, (array) ($data['teams'] ?? array()), $leagues[$m['lg']] ?? s105_fb_league_of(array($m['lg'], 'Giải ' . $m['lg'])));
    }
    return s105_list($events, $feed);
}

function s105_fb_day(string $day): array
{
    return s105_fb_events(S105_Feed::get(s105_fb_path('fixtures', $day)));
}

function s105_fb_live(): array
{
    $list = s105_fb_events(S105_Feed::get('football/live.json'));
    return s105_list(s105_event_pick($list['items'], 'live'), $list);
}

function s105_fb_hot(int $max = 12, array $leagues = array()): array
{
    $list = s105_fb_events(S105_Feed::get('football/hot.json'));
    $items = array_values(array_filter($list['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true) && (!$leagues || in_array((int) $e['league']['id'], $leagues, true))));
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s105_list(array_slice($items, 0, $max), $list);
}

function s105_fb_leagues(): array
{
    $feed = S105_Feed::get('football/leagues.json');
    $items = array();
    foreach ((array) ($feed['data']['d'] ?? array()) as $r) {
        $items[(int) $r[0]] = s105_fb_league_of(array($r[0], $r[1], $r[4], $r[3], $r[5], $r[8] ?? '', $r[9] ?? '')) + array('type' => (string) $r[2], 'season' => (int) $r[6]);
    }
    return s105_list($items, $feed);
}

function s105_fb_zone(string $desc): array
{
    foreach (array('Relegation' => array('down', 'Xuống hạng'), 'Champions League (Play Offs: 1/8' => array('one', 'Vào thẳng vòng 1/8'), 'Champions League (Play Offs' => array('two', 'Đá play-off'), 'Conference League' => array('three', 'Dự Conference League'), 'Europa League' => array('two', 'Dự Europa League'), 'Champions League' => array('one', 'Dự Champions League'), 'Libertadores' => array('one', 'Dự Copa Libertadores'), 'Round of 32' => array('one', 'Vào vòng 1/16'), 'Play Offs' => array('two', 'Đá play-off'), 'Promotion' => array('one', 'Đi tiếp hoặc thăng hạng')) as $word => $zone) {
        if (str_contains($desc, $word)) {
            return $zone;
        }
    }
    return array('', '');
}

function s105_fb_season_name(int $league, int $season): string
{
    if (in_array($league, array(340, 637, 341, 831), true)) {
        return $season > 2023 ? ($season - 1) . '/' . substr((string) $season, 2) : (string) $season;
    }
    $next = $season . '/' . substr((string) ($season + 1), 2);
    if (in_array($league, array(39, 2, 140, 135, 78, 61, 3, 848, 40, 88, 94), true)) {
        return $next;
    }
    $meta = (array) (S105_Feed::get("football/leagues/$league/$season.json")['data']['meta'] ?? array());
    $start = (string) ($meta['start'] ?? '');
    $first = (int) substr($start, 0, 4);
    $last = (int) substr((string) ($meta['end'] ?? ''), 0, 4);
    if ($first === $season - 1) {
        return $first . '/' . substr((string) $season, 2);
    }
    $split = $last === $season + 1 || (($meta['league_type'] ?? '') === 'League' && (int) substr($start, 5, 2) >= 7);
    return $first === $season && $split ? $next : (string) $season;
}

function s105_fb_league_meta(int $id, array $meta): array
{
    if (empty($meta['name'])) {
        $known = s105_fb_leagues()['items'][$id] ?? array();
        return $known ? array_intersect_key($known, array_flip(array('id', 'name', 'country', 'flag', 'logo', 'url'))) : s105_fb_league_of(array($id, 'Giải ' . $id));
    }
    return s105_fb_league_of(array($id, $meta['name'], $meta['country'] ?? '', $meta['logo'] ?? '', $meta['flag'] ?? '', $meta['name_vi'] ?? '', $meta['country_vi'] ?? ''));
}

function s105_fb_table(int $league, int $season = 0): array
{
    $feed = S105_Feed::get("football/standings/$league.json");
    $seasons = (array) ($feed['data']['seasons'] ?? array());
    krsort($seasons);
    $years = array_map('intval', array_keys($seasons));
    if (!$season) {
        foreach ($seasons as $year => $groups) {
            if (array_sum(array_map(fn ($rows) => array_sum(array_map('intval', array_column($rows, 2))), $groups))) {
                $season = (int) $year;
                break;
            }
        }
    }
    $groups = array();
    foreach ((array) ($seasons[$season] ?? array()) as $rows) {
        $name = '';
        $items = array();
        foreach (s105_rows($feed['data']['schema']['standings'] ?? S105_RANK, $rows) as $r) {
            $name = (string) $r['grp'];
            $items[] = array('team' => s105_fb_team((array) ($feed['data']['teams'] ?? array()), $r['tid'], $league), 'zone' => s105_fb_zone((string) $r['desc']), 'form' => str_split((string) $r['form'])) + $r;
        }
        if ($items && ($name !== 'Group Stage' || count($seasons[$season]) === 1)) {
            $groups[] = array('name' => strtr($name, array('Group ' => 'Bảng ', 'Ranking of third-placed teams' => 'Các đội xếp thứ ba')), 'rows' => $items);
        }
    }
    $meta = (array) ($feed['data']['meta'] ?? array());
    $info = s105_fb_league_meta($league, $meta);
    return s105_list($groups, $feed) + array('league' => $info, 'season' => $season, 'seasons' => $years);
}

function s105_fb_season(int $league): int
{
    $played = (int) s105_fb_table($league)['season'];
    $info = s105_fb_leagues()['items'][$league] ?? array('season' => (int) s105_time('Y'), 'type' => '');
    if ($played && $info['type'] === 'Cup' && $info['season'] > $played && !empty(S105_Feed::get("football/leagues/$league/{$info['season']}.json")['data']['fixtures'])) {
        return $info['season'];
    }
    return $played ?: $info['season'];
}

function s105_fb_league(int $league, int $season = 0): array
{
    $season = $season ?: s105_fb_season($league);
    $feed = S105_Feed::get("football/leagues/$league/$season.json");
    $meta = (array) ($feed['data']['meta'] ?? array());
    $info = s105_fb_league_meta($league, $meta);
    $teams = (array) ($feed['data']['teams'] ?? array());
    $events = array();
    foreach (s105_rows($feed['data']['schema']['fixtures'] ?? S105_MATCH, $feed['data']['fixtures'] ?? array()) as $m) {
        $events[] = s105_fb_event($m, $teams, $info);
    }
    usort($events, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s105_list($events, $feed) + array('league' => $info, 'season' => $season, 'meta' => $meta);
}

function s105_fb_scorers(int $league): array
{
    $season = s105_fb_season($league);
    $feed = S105_Feed::get("football/leagues/$league/$season.json");
    $items = array();
    foreach (s105_rows(array('id', 'name', 'first', 'last', 'age', 'nation', 'photo', 'tid', 'team', 'tlogo', 'apps', 'mins', 'goals', 'assists'), $feed['data']['topscorers'] ?? array()) as $r) {
        if ((int) $r['goals'] > 0) {
            $items[] = array('photo' => $r['photo'] !== '' ? s105_image('players', (string) $r['photo']) : '', 'club' => array('id' => (int) $r['tid'], 'name' => s105_team_name((string) $r['team']), 'logo' => $r['tlogo'] !== '' ? s105_image('teams', (string) $r['tlogo']) : '', 'url' => s105_url('team', array($league, (int) $r['tid'], s105_team_name((string) $r['team']))))) + $r;
        }
    }
    usort($items, fn ($a, $b) => array((int) $b['goals'], (int) $b['assists'], (int) $a['mins']) <=> array((int) $a['goals'], (int) $a['assists'], (int) $b['mins']));
    $played = 0;
    foreach (s105_fb_table($league)['items'] as $g) {
        $played = max(array($played, ...array_map('intval', array_column($g['rows'], 'pl'))));
    }
    $seen = $items ? max(array_map('intval', array_column($items, 'apps'))) : 0;
    return s105_list($items, $feed) + array('season' => $season, 'apps' => $seen, 'late' => $seen && $played > $seen + 2 ? $played : 0, 'league' => s105_fb_table($league)['league']);
}

function s105_fb_late(array $scorers): string
{
    return $scorers['late'] ? s105_gap('Danh sách dừng ở ' . $scorers['apps'] . ' trận', 'Các đội đã đá tới ' . $scorers['late'] . ' trận nhưng nguồn mới chốt số bàn của cầu thủ sau ' . $scorers['apps'] . ' trận. Số bàn hiện tại có thể cao hơn.') : '';
}

function s105_fb_counted(array $events): array
{
    $main = in_array('main', array_column($events, 'phase'), true);
    return array_values(array_filter($events, fn ($e) => !$e['given'] && !($main && $e['phase'] === 'extra')));
}

function s105_fb_teams(int $league): array
{
    $season = s105_fb_league($league);
    $counted = array_fill_keys(array_column(s105_fb_counted($season['items']), 'id'), true);
    $teams = array();
    foreach ($season['items'] as $e) {
        if ($e['state'] !== 'ft' || $e['home']['score'] === '') {
            continue;
        }
        foreach (array(array('home', 'away'), array('away', 'home')) as [$us, $them]) {
            $id = $e[$us]['id'];
            $teams[$id] ??= array('team' => $e[$us], 'pl' => 0, 'gf' => 0, 'ga' => 0, 'clean' => 0, 'blank' => 0, 'both' => 0, 'over' => 0, 'home' => array(0, 0, 0), 'away' => array(0, 0, 0), 'form' => array());
            $a = (int) $e[$us]['score'];
            $b = (int) $e[$them]['score'];
            $t = &$teams[$id];
            $t['form'][] = array('r' => $a > $b ? 'W' : ($a === $b ? 'D' : 'L'), 'e' => $e);
            if (!isset($counted[$e['id']])) {
                unset($t);
                continue;
            }
            $t['pl']++;
            $t['gf'] += $a;
            $t['ga'] += $b;
            $t['clean'] += $b === 0 ? 1 : 0;
            $t['blank'] += $a === 0 ? 1 : 0;
            $t['both'] += $a && $b ? 1 : 0;
            $t['over'] += $a + $b > 2 ? 1 : 0;
            $t[$us][$a > $b ? 0 : ($a === $b ? 1 : 2)]++;
            unset($t);
        }
    }
    return array('items' => $teams) + $season;
}

function s105_fb_open(array $events): string
{
    $open = count(s105_event_pick($events, 'unk'));
    return $open ? s105_gap($open . ' trận nguồn chưa chốt', 'Các trận này đã qua giờ đá nhưng chưa có kết quả xác nhận nên không được tính.') : '';
}

function s105_fb_totals(array $events): array
{
    $n = array('done' => 0, 'goals' => 0, 'home' => 0, 'draw' => 0, 'away' => 0, 'over' => 0, 'both' => 0, 'first' => 0, 'open' => 0, 'scores' => array());
    foreach ($events as $e) {
        if ($e['state'] === 'unk') {
            $n['open']++;
        }
        if ($e['state'] !== 'ft' || $e['home']['score'] === '') {
            continue;
        }
        $a = (int) $e['home']['score'];
        $b = (int) $e['away']['score'];
        $n['done']++;
        $n['goals'] += $a + $b;
        $n[$a > $b ? 'home' : ($a === $b ? 'draw' : 'away')]++;
        $n['over'] += $a + $b > 2 ? 1 : 0;
        $n['both'] += $a && $b ? 1 : 0;
        $n['first'] += (int) ($e['half'][0] ?? 0) + (int) ($e['half'][1] ?? 0);
        $n['scores']["$a-$b"] = ($n['scores']["$a-$b"] ?? 0) + 1;
    }
    arsort($n['scores']);
    return $n;
}

function s105_fb_match(int $league, int $id): array
{
    $feed = S105_Feed::get("football/match/$league/$id.json");
    $d = $feed['data'];
    if (!$d || empty($d['info'])) {
        return array('state' => $feed['state'] === 'ok' ? 'missing' : $feed['state'], 'at' => $feed['at'], 'event' => null);
    }
    $info = s105_rows($d['schema']['info'], array($d['info']))[0];
    $info['vid'] = $d['venue'] ? ($d['venue'][1] ?? '') . '|' . ($d['venue'][2] ?? '') : $info['vid'];
    $event = s105_fb_event($info, (array) $d['teams'], s105_fb_league_of((array) $d['league']));
    $stop = $event['state'] === 'unk' && !in_array($info['sts'], array('NS', 'TBD'), true) && (int) $info['el'] < 88 ? ($info['sts'] === 'HT' ? 'giờ nghỉ giữa hiệp' : ((int) $info['el'] ? 'phút ' . (int) $info['el'] : 'giữa trận')) : '';
    $side = fn ($tid) => (int) $tid === $event['home']['id'] ? 'home' : 'away';
    $stats = array();
    $names = array('Ball Possession' => 'Kiểm soát bóng', 'expected_goals' => 'Bàn thắng kỳ vọng (xG)', 'Total Shots' => 'Tổng cú sút', 'Shots on Goal' => 'Sút trúng đích', 'Shots off Goal' => 'Sút ra ngoài', 'Blocked Shots' => 'Sút bị chặn', 'Shots insidebox' => 'Sút trong vòng cấm', 'Shots outsidebox' => 'Sút ngoài vòng cấm', 'Corner Kicks' => 'Phạt góc', 'Offsides' => 'Việt vị', 'Fouls' => 'Phạm lỗi', 'Yellow Cards' => 'Thẻ vàng', 'Red Cards' => 'Thẻ đỏ', 'Goalkeeper Saves' => 'Cứu thua', 'Total passes' => 'Tổng đường chuyền', 'Passes accurate' => 'Chuyền chính xác', 'Passes %' => 'Tỷ lệ chuyền chính xác', 'goals_prevented' => 'Bàn thua ngăn được');
    foreach ((array) ($d['stats_summary']['summary'] ?? array()) as [$type, $a, $b]) {
        $stats[$type] = array('name' => $names[$type] ?? $type, 'home' => $a === '' || $a === null ? '0' : (string) $a, 'away' => $b === '' || $b === null ? '0' : (string) $b);
    }
    $events = array();
    $beats = s105_rows($d['schema']['events'], $d['events'] ?? array());
    usort($beats, fn ($a, $b) => array((int) $a['el'], (int) $a['ex']) <=> array((int) $b['el'], (int) $b['ex']));
    foreach ($beats as $r) {
        $kind = match (true) {
            $r['type'] === 'Goal' && str_contains((string) $r['detail'], 'Missed') => 'miss',
            $r['type'] === 'Goal' && str_contains((string) $r['detail'], 'Own') => 'own',
            $r['type'] === 'Goal' => 'goal',
            $r['type'] === 'Card' => str_contains((string) $r['detail'], 'Red') ? 'red' : 'yellow',
            $r['type'] === 'subst' => 'sub',
            default => 'var',
        };
        $words = array('miss' => 'Hỏng phạt đền', 'own' => 'Phản lưới', 'goal' => $r['detail'] === 'Penalty' ? 'Bàn thắng, phạt đền' : 'Bàn thắng', 'red' => 'Thẻ đỏ', 'yellow' => 'Thẻ vàng', 'sub' => 'Thay người', 'var' => 'VAR');
        $events[] = array('kind' => $kind, 'text' => $words[$kind], 'min' => max(0, (int) $r['el']) . ($r['ex'] !== '' && $r['ex'] !== null ? '+' . $r['ex'] : '') . "'", 'side' => $side($r['tid']), 'player' => (string) $r['pn'], 'other' => (string) $r['an']);
    }
    $lineups = array();
    foreach (s105_rows($d['schema']['lineups'], $d['lineups'] ?? array()) as $r) {
        $lineups[$side($r['tid'])] = array('shape' => (string) $r['formation'], 'coach' => (string) $r['coach_name'], 'xi' => array(), 'subs' => array());
    }
    foreach (array('xi', 'subs') as $key) {
        foreach (s105_rows($d['schema'][$key], $d[$key] ?? array()) as $r) {
            if (isset($lineups[$side($r['tid'])])) {
                $lineups[$side($r['tid'])][$key][] = $r;
            }
        }
    }
    $players = array_map(fn ($r) => array('side' => $side($r['tid']), 'photo' => $r['photo'] !== '' ? s105_image('players', (string) $r['photo']) : '') + $r, s105_rows($d['schema']['players'], $d['players'] ?? array()));
    $h2h = array();
    foreach (s105_rows($d['h2h']['schema'] ?? S105_MATCH, $d['h2h']['matches'] ?? array()) as $m) {
        if ((int) $m['id'] === (int) $info['id']) {
            continue;
        }
        $h2h[] = s105_fb_event($m, (array) $d['h2h']['teams'], s105_fb_league_of((array) ($d['h2h']['leagues'][$m['lg']] ?? array($m['lg'], ''))));
    }
    foreach ($h2h as &$old) {
        if ($old['season'] !== $event['season'] || $old['league']['id'] !== $event['league']['id']) {
            $old['url'] = '';
        }
    }
    unset($old);
    usort($h2h, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    $percent = array_map(fn ($p) => (int) $p, (array) ($d['prediction']['percent'] ?? array()));
    $form = array();
    foreach (array('home', 'away') as $key) {
        $form[$key] = array();
        foreach (s105_rows(S105_MINI, $d['team_context'][$key]['recent'] ?? array()) as $m) {
            $us = (int) $m['h'] === $event[$key]['id'];
            $form[$key][] = array('res' => (string) $m['res'], 'score' => $m['gh'] . '-' . $m['ga'], 'day' => (string) $m['dt'], 'home' => $us);
        }
    }
    $odds = $d['main_odds']['row'][1] ?? array();
    return array(
        'state' => $feed['state'], 'at' => $feed['at'], 'event' => $event, 'stop' => $stop, 'season' => (int) $info['ss'], 'referee' => (string) $info['rf'], 'events' => $events, 'stats' => $stats, 'lineups' => $lineups,
        'players' => $players, 'h2h' => $h2h, 'percent' => count($percent) === 3 && array_sum($percent) > 0 ? $percent : array(), 'form' => $form, 'odds' => count((array) $odds) === 3 ? array_map('floatval', $odds) : array(),
    );
}

function s105_fb_match_or_plan(int $league, int $id): array
{
    $m = s105_fb_match($league, $id);
    if ($m['state'] !== 'missing' || !isset(s105_fb_leagues()['items'][$league])) {
        return $m;
    }
    $list = s105_fb_league($league);
    foreach ($list['items'] as $e) {
        if ((int) $e['id'] === $id && $e['url'] !== '') {
            return array(
                'state' => $list['state'], 'at' => $list['at'], 'event' => $e, 'stop' => '', 'season' => (int) $list['season'], 'referee' => '', 'events' => array(), 'stats' => array(), 'lineups' => array(),
                'players' => array(), 'h2h' => array(), 'percent' => array(), 'form' => array('home' => array(), 'away' => array()), 'odds' => array(),
            );
        }
    }
    return $m;
}

function s105_fb_stop(array $m): string
{
    return $m['stop'] !== '' ? s105_gap('Số liệu dừng ở ' . $m['stop'], 'Nguồn chưa cập nhật tới hết trận, nên diễn biến, số cú sút và điểm cầu thủ dưới đây có thể thiếu phần cuối.') : '';
}

function s105_fb_odds(string $day): array
{
    $feed = S105_Feed::get(s105_fb_path('odds', $day));
    $items = array();
    foreach ((array) ($feed['data']['odds'] ?? array()) as $id => [$mw, $cs]) {
        $mw = array_map('floatval', (array) $mw);
        if (count($mw) !== 3 || min($mw) <= 1) {
            continue;
        }
        $sum = array_sum(array_map(fn ($o) => 1 / $o, $mw));
        $scores = array();
        foreach ((array) $cs as $row) {
            if (is_array($row) && (float) ($row[1] ?? 0) > 1) {
                $scores[str_replace(':', '-', (string) $row[0])] = (float) $row[1];
            }
        }
        $all = array_sum(array_map(fn ($o) => 1 / $o, $scores));
        asort($scores);
        $items[(int) $id] = array('odds' => $mw, 'chance' => array_map(fn ($o) => 100 / $o / $sum, $mw), 'scores' => array_map(fn ($o) => 100 / $o / $all, array_slice($scores, 0, 6, true)));
    }
    return s105_list($items, $feed);
}

function s105_fb_chances(string $day, bool $open = true): array
{
    S105_Feed::many(array(s105_fb_path('fixtures', $day), s105_fb_path('odds', $day)));
    $odds = s105_fb_odds($day);
    $list = s105_fb_day($day);
    $items = array();
    foreach ($list['items'] as $e) {
        if (isset($odds['items'][$e['id']]) && (!$open || $e['state'] === 'ns')) {
            $items[] = $odds['items'][$e['id']] + $e;
        }
    }
    usort($items, fn ($a, $b) => array(-$a['hot'], $a['ts']) <=> array(-$b['hot'], $b['ts']));
    return s105_list($items, $odds['state'] === 'ok' ? $list : $odds);
}

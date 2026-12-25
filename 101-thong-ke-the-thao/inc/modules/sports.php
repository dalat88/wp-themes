<?php
defined('ABSPATH') || exit;

const S199_SPORTS = array(
    'football' => array('Bóng đá', 'bàn'),
    'basketball' => array('Bóng rổ', 'điểm'),
    'volleyball' => array('Bóng chuyền', 'set'),
    'baseball' => array('Bóng chày', 'run'),
    'hockey' => array('Khúc côn cầu', 'bàn'),
    'handball' => array('Bóng ném', 'bàn'),
    'nfl' => array('Bóng bầu dục Mỹ', 'điểm'),
    'rugby' => array('Bóng bầu dục rugby', 'điểm'),
    'afl' => array('Bóng đá Úc', 'điểm'),
    'mma' => array('MMA', ''),
    'formula-1' => array('Đua xe F1', ''),
    'tennis' => array('Tennis', 'set'),
    'badminton' => array('Cầu lông', 'ván'),
);

const S199_LANDS = array('USA' => 'Mỹ', 'World' => 'Quốc tế', 'Europe' => 'Châu Âu', 'England' => 'Anh', 'Spain' => 'Tây Ban Nha', 'Italy' => 'Ý', 'Germany' => 'Đức', 'France' => 'Pháp', 'Japan' => 'Nhật Bản', 'South-Korea' => 'Hàn Quốc', 'China' => 'Trung Quốc', 'Russia' => 'Nga', 'Turkey' => 'Thổ Nhĩ Kỳ', 'Greece' => 'Hy Lạp', 'Poland' => 'Ba Lan', 'Portugal' => 'Bồ Đào Nha', 'Netherlands' => 'Hà Lan', 'Belgium' => 'Bỉ', 'Sweden' => 'Thuỵ Điển', 'Norway' => 'Na Uy', 'Denmark' => 'Đan Mạch', 'Finland' => 'Phần Lan', 'Switzerland' => 'Thuỵ Sĩ', 'Austria' => 'Áo', 'Australia' => 'Úc', 'Mexico' => 'Mexico', 'Brazil' => 'Brazil', 'Argentina' => 'Argentina', 'Canada' => 'Canada', 'Vietnam' => 'Việt Nam', 'Thailand' => 'Thái Lan', 'Indonesia' => 'Indonesia', 'Philippines' => 'Philippines', 'India' => 'Ấn Độ', 'Asia' => 'Châu Á', 'Czech-Republic' => 'Séc', 'Romania' => 'Romania', 'Ukraine' => 'Ukraine', 'Hungary' => 'Hungary', 'Croatia' => 'Croatia', 'Serbia' => 'Serbia', 'Slovenia' => 'Slovenia', 'Dominican-Republic' => 'Cộng hoà Dominica', 'Cuba' => 'Cuba', 'Venezuela' => 'Venezuela', 'Puerto-Rico' => 'Puerto Rico', 'Israel' => 'Israel', 'Saudi-Arabia' => 'Ả Rập Xê Út', 'South-Africa' => 'Nam Phi', 'Egypt' => 'Ai Cập', 'Lithuania' => 'Litva', 'Lebanon' => 'Liban', 'Congo-DR' => 'CHDC Congo', 'Hong-Kong' => 'Hồng Kông', 'Laos' => 'Lào', 'United-Arab-Emirates' => 'UAE', 'Cyprus' => 'Síp', 'Northern-Ireland' => 'Bắc Ireland', 'Trinidad-And-Tobago' => 'Trinidad và Tobago', 'Georgia' => 'Gruzia', 'Bosnia-and-Herzegovina' => 'Bosnia và Herzegovina', 'Antigua-And-Barbuda' => 'Antigua và Barbuda', 'Taiwan' => 'Đài Loan', 'United-Kingdom' => 'Vương quốc Anh', 'Africa' => 'Châu Phi', 'South-America' => 'Nam Mỹ', 'Cambodia' => 'Campuchia', 'Macedonia' => 'Bắc Macedonia', 'North-Macedonia' => 'Bắc Macedonia', 'Ivory-Coast' => 'Bờ Biển Ngà', 'Morocco' => 'Ma Rốc', 'Wales' => 'Xứ Wales', 'Faroe-Islands' => 'Quần đảo Faroe');

function s199_sp_path(string $day): string
{
    return 'sports/' . str_replace('-', '', $day) . '.json';
}

function s199_sp_status(string $sport, array $it): array
{
    $code = strtoupper((string) ($it['ss'] ?? ''));
    $ts = (int) ($it['ts'] ?? 0);
    $has = isset($it['sc']['h'], $it['sc']['a']);
    $old = $ts && $ts < time() - 6 * HOUR_IN_SECONDS;
    $done = array('FT' => 'Kết thúc', 'AET' => 'Sau hiệp phụ', 'PEN' => 'Luân lưu', 'AOT' => 'Sau hiệp phụ', 'AP' => 'Sau luân lưu', 'AWD' => 'Xử thua');
    if (isset($done[$code])) {
        return array('ft', $done[$code]);
    }
    if (in_array($code, array('PST', 'POST'), true)) {
        return array('off', 'Hoãn');
    }
    if (in_array($code, array('CANC', 'ABD', 'INT', 'SUSP'), true)) {
        return array('off', $code === 'CANC' ? 'Huỷ' : 'Gián đoạn');
    }
    if ($code === 'NS' || $code === 'TBD') {
        return $old ? array('unk', 'Nguồn chưa chốt') : array('ns', '');
    }
    $live = preg_match('/^(?:Q|P|S|H|IN|OT|BT|HT|ET)(\d*)$/', $code, $m) || ($it['st'] ?? '') === 'live';
    if ($live) {
        $unit = array('basketball' => 'Hiệp', 'nfl' => 'Hiệp', 'hockey' => 'Hiệp', 'volleyball' => 'Set', 'baseball' => 'Lượt', 'handball' => 'Hiệp', 'rugby' => 'Hiệp')[$sport] ?? 'Hiệp';
        $text = $code === 'HT' ? 'Nghỉ giữa trận' : (str_starts_with($code, 'OT') ? 'Hiệp phụ' : (!empty($m[1]) ? $unit . ' ' . $m[1] : 'Đang đấu'));
        return $old ? array('unk', 'Nguồn chưa chốt') : array('live', $text);
    }
    if ($code === '' && $ts && s199_time('H:i', $ts) === '00:00' && $ts > time() - ($has ? 14 * HOUR_IN_SECONDS : DAY_IN_SECONDS)) {
        return $has ? array('unk', 'Nguồn chưa chốt') : array('ns', '');
    }
    if ($has) {
        return $ts && $ts < time() - 3 * HOUR_IN_SECONDS ? array('ft', 'Kết thúc') : array('unk', 'Chưa rõ trạng thái');
    }
    return array('unk', 'Chưa rõ trạng thái');
}

function s199_sp_parts(string $sport, array $it): array
{
    $p = (array) ($it['sc']['p'] ?? array());
    if ($sport === 'baseball') {
        $home = (array) ($p['home']['innings'] ?? array());
        $away = (array) ($p['away']['innings'] ?? array());
        $parts = array();
        foreach ($home + $away as $i => $x) {
            if (($home[$i] ?? null) !== null || ($away[$i] ?? null) !== null) {
                $parts[$i] = array($home[$i] ?? 0, $away[$i] ?? 0);
            }
        }
        ksort($parts);
        return array(array_values($parts), array_map(fn ($i) => $i === 'extra' ? 'EX' : (string) $i, array_keys($parts)));
    }
    $parts = $names = array();
    foreach (array('quarter_1' => 'H1', 'quarter_2' => 'H2', 'quarter_3' => 'H3', 'quarter_4' => 'H4', 'over_time' => 'HP', 'overtime' => 'HP', 'first' => '1', 'second' => '2', 'third' => '3', 'fourth' => '4', 'fifth' => '5') as $key => $name) {
        if (isset($p['home'][$key], $p['away'][$key])) {
            $parts[] = array($p['home'][$key], $p['away'][$key]);
            $names[] = $name;
        }
    }
    if ($sport === 'basketball' && $names === array('H1', 'H2', 'H3', 'H4') && isset($it['sc']['h'], $it['sc']['a'])) {
        $base = array(array_sum(array_column($parts, 0)), array_sum(array_column($parts, 1)));
        $more = array((int) $it['sc']['h'] - $base[0], (int) $it['sc']['a'] - $base[1]);
        if ($base[0] && $base[0] === $base[1] && min($more) >= 0 && max($more) > 0) {
            $parts[] = $more;
            $names[] = 'HP';
        }
    }
    if (!$parts && isset($p['halftime']['h'])) {
        return array(array(), array());
    }
    return array($parts, $names);
}

function s199_sp_event(string $sport, array $it): ?array
{
    if (empty($it['h']['n']) || empty($it['a']['n']) || empty($it['ts'])) {
        return null;
    }
    [$state, $label] = s199_sp_status($sport, $it);
    [$parts, $names] = s199_sp_parts($sport, $it);
    $label = $label === 'Kết thúc' && $sport === 'basketball' && in_array('HP', $names, true) ? 'Sau hiệp phụ' : $label;
    $side = function (string $key) use ($it, $sport): array {
        $logo = $sport === 'football' && !empty($it[$key]['lg']) && ctype_digit((string) $it[$key]['lg']) ? s199_image('teams', (string) $it[$key]['lg']) : '';
        return array('id' => (string) ($it[$key]['i'] ?? ''), 'name' => html_entity_decode((string) $it[$key]['n'], ENT_QUOTES), 'logo' => $logo, 'score' => $it['sc'][$key] ?? '');
    };
    $country = (string) ($it['l']['c'] ?? '');
    $half = $it['sc']['p']['halftime'] ?? null;
    return s199_event(array(
        'sport' => $sport, 'id' => (string) $it['i'], 'ts' => (int) $it['ts'], 'state' => $state, 'label' => $label, 'round' => $sport === 'football' ? (string) ($it['r'] ?? '') : '',
        'venue' => (string) ($it['v'] ?? ''), 'parts' => $state === 'ns' ? array() : $parts, 'part_names' => $names, 'note' => isset($half['h'], $half['a']) && $state !== 'ns' ? 'Hiệp 1: ' . $half['h'] . '-' . $half['a'] : '',
        'league' => array('id' => (string) ($it['l']['i'] ?? ''), 'name' => (string) ($it['l']['n'] ?? ''), 'country' => S199_LANDS[str_replace(' ', '-', $country)] ?? str_replace('-', ' ', $country)),
        'home' => $side('h'), 'away' => $side('a'),
    ));
}

function s199_sp_rows(string $sport, string $day): array
{
    $items = array();
    foreach (array(s199_time('Y-m-d', s199_day_ts($day) - DAY_IN_SECONDS), $day) as $file) {
        $feed = S199_Feed::get(s199_sp_path($file));
        foreach ((array) ($feed['data']['data'][$sport]['it'] ?? array()) as $it) {
            $e = s199_time('Y-m-d', (int) ($it['ts'] ?? 0)) === $day ? s199_sp_event($sport, (array) $it) : null;
            $stuck = $file !== $day && $file < s199_day() && (int) ($it['ts'] ?? 0) < time();
            if ($e && (!$stuck || in_array($e['state'], array('ft', 'off'), true))) {
                $items[] = $e;
            }
        }
    }
    return $items;
}

function s199_sp_day(string $day, array $sports = array(), string $league = ''): array
{
    $feed = S199_Feed::get(s199_sp_path($day));
    $sports = $sports ?: S199_SITE['sports'];
    $items = array();
    $known = false;
    foreach ($sports as $sport) {
        $list = $sport === 'football' ? call_user_func('s199_fb_day', $day) : array('items' => array());
        if ($list['items'] && !in_array($feed['state'], array('ok', 'stale'), true)) {
            $feed = array('state' => $list['state'], 'at' => $list['at']);
        }
        $known = $known || $list['items'] || isset($feed['data']['data'][$sport]);
        foreach ($list['items'] ?: ($known ? s199_sp_rows($sport, $day) : array()) as $e) {
            if ($league === '' || $e['league']['name'] === $league) {
                $items[$sport . $e['home']['name'] . '|' . $e['away']['name'] . $e['ts']] ??= $e;
            }
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $list = s199_list($items, $feed);
    if ($feed['state'] === 'ok' && !$known) {
        $list['state'] = 'missing';
    }
    return $list;
}

function s199_sp_span(int $from, int $to, array $sports = array(), string $league = ''): array
{
    $days = array_map('s199_day', range($from, $to));
    S199_Feed::many(array_map('s199_sp_path', array_map('s199_day', range($from - 1, $to))));
    $items = array();
    $feed = array('state' => 'missing', 'at' => 0);
    foreach ($days as $day) {
        $list = s199_sp_day($day, $sports, $league);
        foreach ($list['items'] as $e) {
            $items[$e['sport'] . $e['id']] = $e;
        }
        if ($list['at'] > $feed['at'] || $feed['state'] === 'missing') {
            $feed = array('state' => $list['state'] === 'empty' ? 'ok' : $list['state'], 'at' => $list['at']);
        }
    }
    return s199_list(array_values($items), $items ? array('state' => $feed['state'] === 'stale' ? 'stale' : 'ok', 'at' => $feed['at']) : $feed);
}

function s199_sp_leagues(array $events): array
{
    $out = array();
    foreach ($events as $e) {
        $key = $e['sport'] . ':' . $e['league']['id'];
        $out[$key] ??= array('league' => $e['league'], 'sport' => $e['sport'], 'games' => 0, 'done' => 0, 'points' => 0, 'home' => 0, 'margin' => 0);
        $out[$key]['games']++;
        if ($e['state'] === 'ft' && $e['home']['score'] !== '') {
            $out[$key]['done']++;
            $out[$key]['points'] += (int) $e['home']['score'] + (int) $e['away']['score'];
            $out[$key]['home'] += $e['home']['win'] ? 1 : 0;
            $out[$key]['margin'] += abs((int) $e['home']['score'] - (int) $e['away']['score']);
        }
    }
    uasort($out, fn ($a, $b) => $b['games'] <=> $a['games']);
    return array_values($out);
}

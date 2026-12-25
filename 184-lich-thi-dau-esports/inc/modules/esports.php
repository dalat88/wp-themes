<?php
defined('ABSPATH') || exit;

const S190_GAMES = array(
    'cs2' => array(3, 'CS2', 'Counter-Strike 2', 'map'),
    'dota2' => array(4, 'Dota 2', 'Dota 2', 'ván'),
    'lol' => array(1, 'LMHT', 'Liên Minh Huyền Thoại', 'ván'),
    'valorant' => array(26, 'Valorant', 'Valorant', 'map'),
    'mlbb' => array(34, 'MLBB', 'Mobile Legends: Bang Bang', 'ván'),
    'aov' => array(27, 'KoG / AoV', 'King of Glory, Arena of Valor', 'ván'),
    'r6' => array(24, 'R6', 'Rainbow Six Siege', 'map'),
    'rl' => array(22, 'Rocket League', 'Rocket League', 'ván'),
    'ow' => array(14, 'Overwatch', 'Overwatch 2', 'map'),
    'cod' => array(23, 'Call of Duty', 'Call of Duty', 'map'),
    'sc2' => array(29, 'StarCraft II', 'StarCraft II', 'ván'),
    'fc' => array(25, 'EA FC', 'EA Sports FC', 'ván'),
    'pubg' => array(20, 'PUBG', 'PUBG', 'trận'),
);

function s190_es_path(string $day): string
{
    return 'esports/' . str_replace('-', '', $day) . '.json';
}

function s190_es_key(int $id): string
{
    foreach (S190_GAMES as $key => [$game]) {
        if ($game === $id) {
            return $key;
        }
    }
    return '';
}

function s190_es_round(string $name): string
{
    $name = trim((string) preg_replace('/:?\s*[^:]+\s+vs\.?\s+[^:]+$/iu', '', $name));
    $words = array(
        'grand finals?' => 'Chung kết tổng', 'upper bracket' => 'Nhánh thắng', 'lower bracket' => 'Nhánh thua', 'quarter-?finals?' => 'tứ kết', 'semi-?finals?' => 'bán kết', 'third place(?: match| decider)?' => 'Tranh hạng ba',
        'decider(?: match)?' => 'Trận quyết định', 'elimination match' => 'Trận loại trực tiếp', 'opening match' => 'Trận mở màn', 'winners? match' => 'Trận nhánh thắng', 'finals?' => 'chung kết', 'group stage' => 'Vòng bảng', 'regular season' => 'Vòng chính',
        'playoffs?' => 'Vòng loại trực tiếp', 'play-?in' => 'Vòng play-in', 'swiss stage' => 'Vòng Thuỵ Sĩ', 'qualifiers?' => 'Vòng loại', 'group (?=\w{1,2}\b)' => 'Bảng ', 'stage (?=\d)' => 'Giai đoạn ', 'round' => 'vòng', 'match' => 'trận',
    );
    $name = (string) preg_replace(array_map(fn ($w) => '/\b' . $w . (str_ends_with($w, ')') && str_contains($w, '(?=') ? '' : '\b') . '/iu', array_keys($words)), array_values($words), $name);
    return mb_strtoupper(mb_substr($name, 0, 1)) . mb_substr($name, 1);
}

function s190_es_prize(string $prize): string
{
    return preg_match('/^([\d.,]+) (.+)$/', $prize, $m) ? number_format((float) str_replace(',', '', $m[1]), 0, ',', '.') . ' ' . strtr($m[2], array('United States Dollar' => 'USD', 'Euro' => 'EUR', 'Chinese Yuan' => 'CNY', 'British Pound' => 'GBP')) : $prize;
}

function s190_es_event(array $m, array $d, string $day): ?array
{
    $actors = (array) ($d['actors'] ?? array());
    $sides = array();
    foreach (array(0, 1) as $i) {
        $key = (string) ($m['op'][$i] ?? '');
        $row = (array) ($actors[$key] ?? array());
        $score = '';
        foreach ((array) $m['rs'] as $j => $pair) {
            if ((string) ($pair[0] ?? '') !== '' ? str_ends_with($key, ':' . $pair[0]) : $j === $i) {
                $score = $pair[1] ?? '';
            }
        }
        $sides[] = array('id' => $key, 'name' => (string) ($row[2] ?? 'Chờ xác định'), 'code' => (string) ($row[3] ?? ''), 'land' => (string) ($row[5] ?? ''), 'score' => $score, 'win' => $key !== '' && $m['win'] === $key);
    }
    $league = (array) ($d['leagues'][$m['lg']] ?? array($m['lg'], ''));
    $series = (array) ($d['series'][$m['sr']] ?? array());
    $stage = (array) ($d['tournaments'][$m['tr']] ?? array());
    $game = s190_es_key((int) $m['vg']);
    $ts = (int) ($m['sd'] ?: $m['ts']);
    $state = match ($m['status']) {
        'running' => $ts < time() - 12 * HOUR_IN_SECONDS ? 'unk' : 'live',
        'finished' => 'ft',
        'canceled', 'postponed' => 'off',
        default => $ts && $ts < time() - 6 * HOUR_IN_SECONDS ? 'unk' : 'ns',
    };
    $bo = (int) $m['bo'];
    $streams = array();
    foreach ((array) $m['ss'] as $id) {
        $s = (array) ($d['streams'][$id] ?? array());
        $url = (string) ($d['urls'][$s[3] ?? ''] ?? '');
        if (preg_match('~^https://(?:www\.)?(?:twitch\.tv|youtube\.com|kick\.com|sooplive\.com)/~', $url)) {
            $streams[$url] = array('url' => $url, 'lang' => strtoupper((string) $s[1]), 'main' => !empty($s[0]), 'host' => ucfirst((string) strtok(str_replace('www.', '', (string) wp_parse_url($url, PHP_URL_HOST)), '.')));
        }
    }
    $games = array();
    foreach ((array) $m['gl'] as $id) {
        $g = (array) ($d['games'][$id] ?? array());
        if ($g) {
            $games[(int) $g[1]] = array('pos' => (int) $g[1], 'status' => (string) $g[2], 'mins' => (int) $g[3], 'win' => (string) $g[7] === '' ? '' : (str_ends_with($sides[0]['id'], ':' . $g[7]) ? 'home' : (str_ends_with($sides[1]['id'], ':' . $g[7]) ? 'away' : '')));
        }
    }
    ksort($games);
    return s190_event(array(
        'sport' => 'esports', 'id' => (int) $m['id'], 'ts' => $ts, 'state' => $state, 'label' => $state === 'live' ? 'Trực tiếp' : ($state === 'off' ? ($m['status'] === 'canceled' ? 'Huỷ' : 'Hoãn') : ''),
        'game' => $game, 'bo' => $bo, 'format' => $bo ? ($m['type'] === 'first_to' ? 'FT' : 'BO') . $bo : '', 'round' => s190_es_round((string) $m['name']), 'stage' => (string) ($stage[1] ?? ''), 'tier' => strtoupper((string) ($stage[6] ?? '')), 'prize' => (string) ($stage[7] ?? ''),
        'season' => (string) ($series[2] ?? ''), 'streams' => array_values($streams), 'games' => array_values($games), 'hot' => array('S' => 5, 'A' => 4, 'B' => 3, 'C' => 2)[strtoupper((string) ($stage[6] ?? ''))] ?? 1,
        'league' => array('id' => (string) $m['lg'], 'name' => s190_es_title((string) $league[1], $game), 'country' => S190_GAMES[$game][1] ?? ''),
        'home' => $sides[0], 'away' => $sides[1], 'url' => s190_url('es-match', array($day, (int) $m['id'], $sides[0]['name'] . ' vs ' . $sides[1]['name'])),
    ));
}

function s190_es_title(string $name, string $game): string
{
    $name = trim($name);
    $short = trim((string) preg_replace('/\b(?:epicbet|betboom|1xbet|melbet|parimatch|pari|winline|fonbet|ggbet|thunderpick|stake|rivalry|betway|bet365|roobet|mostbet|leon\.bet)\b\s*/i', '', $name));
    return $short === $name ? $name : trim((S190_GAMES[$game][1] ?? '') . ' ' . $short);
}

function s190_es_mine(array $e): bool
{
    $want = S190_SITE['esports'] ?? array();
    return (empty($want['game']) || $e['game'] === $want['game']) && (empty($want['league']) || in_array($e['league']['name'], (array) $want['league'], true));
}

function s190_es_day(string $day, string $game = '', bool $mine = true): array
{
    $feed = S190_Feed::get(s190_es_path($day));
    $d = $feed['data'];
    $items = array();
    foreach (s190_rows((array) ($d['schema']['matches'] ?? array()), array_values((array) ($d['matches'] ?? array()))) as $m) {
        $e = s190_es_event($m, $d, $day);
        if ($e && s190_time('Y-m-d', $e['ts']) === $day && ($game === '' || $e['game'] === $game) && (!$mine || s190_es_mine($e))) {
            $items[] = $e;
        }
    }
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return s190_list($items, $feed);
}

function s190_es_span(int $from, int $to, string $game = ''): array
{
    $days = array_map('s190_day', range($from, $to));
    S190_Feed::many(array_map('s190_es_path', $days));
    $items = array();
    $at = 0;
    $state = 'missing';
    foreach ($days as $day) {
        $list = s190_es_day($day, $game);
        $items = array_merge($items, $list['items']);
        if ($list['at'] >= $at) {
            $at = $list['at'];
            $state = in_array($list['state'], array('ok', 'empty'), true) ? 'ok' : $list['state'];
        }
        S190_Feed::drop(s190_es_path($day));
    }
    return s190_list($items, array('state' => $items && $state !== 'stale' ? 'ok' : $state, 'at' => $at));
}

function s190_es_match(string $day, int $id): array
{
    $feed = S190_Feed::get(s190_es_path($day));
    $d = $feed['data'];
    $row = $d['matches'][$id] ?? null;
    $event = $row ? s190_es_event(s190_rows($d['schema']['matches'], array($row))[0], $d, $day) : null;
    return array('state' => $event ? $feed['state'] : ($feed['state'] === 'ok' ? 'missing' : $feed['state']), 'at' => $feed['at'], 'event' => $event);
}

function s190_es_store(): array
{
    $file = s190_cache_dir('season') . '/rows.json';
    $data = json_decode((string) @file_get_contents($file), true);
    return is_array($data) ? $data : array('days' => array(), 'rows' => array());
}

function s190_es_collect(float $until): bool
{
    $span = (int) (S190_SITE['esports']['back'] ?? 0);
    if (!$span) {
        return false;
    }
    $store = s190_es_store();
    $store['rows'] = array_filter($store['rows'], fn ($r) => $r['ts'] > time() - ($span + 30) * DAY_IN_SECONDS);
    $store['days'] = array_filter($store['days'], fn ($d) => $d > s190_day(-$span - 30), ARRAY_FILTER_USE_KEY);
    $need = array_values(array_diff(array_map('s190_day', range(-2, -$span)), array_keys($store['days'])));
    foreach (array_chunk($need, 8) as $chunk) {
        if (microtime(true) > $until) {
            return true;
        }
        S190_Feed::many(array_map('s190_es_path', $chunk));
        $bad = 0;
        foreach ($chunk as $day) {
            $list = s190_es_day($day);
            if ($list['state'] === 'error') {
                $bad++;
                continue;
            }
            $store['days'][$day] = count($list['items']);
            foreach ($list['items'] as $e) {
                unset($e['games'], $e['streams']);
                $store['rows'][$e['id']] = $e;
            }
            S190_Feed::drop(s190_es_path($day));
            @unlink(s190_cache_dir('data/esports') . '/' . str_replace('-', '', $day) . '.json');
        }
        @file_put_contents(s190_cache_dir('season') . '/rows.json', wp_json_encode($store, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
        if ($bad === count($chunk)) {
            return false;
        }
    }
    return false;
}
add_filter('s190_work', fn ($more, $until) => s190_es_collect((float) $until) || $more, 10, 2);
add_action('s190_collect', fn () => s190_work_start());
add_action('init', function () {
    if (!empty(S190_SITE['esports']['back']) && s190_is_active() && !wp_next_scheduled('s190_collect')) {
        wp_schedule_event(time() + 5 * MINUTE_IN_SECONDS, 'twicedaily', 's190_collect');
    }
});

function s190_es_past(int $max = 60): array
{
    $store = s190_es_store();
    $rows = array();
    foreach ($store['rows'] as $r) {
        if ($r['state'] === 'ft') {
            $rows[$r['id']] = s190_event($r);
        }
    }
    foreach (s190_es_span(-2, 0)['items'] as $e) {
        if ($e['state'] === 'ft') {
            $rows[$e['id']] = $e;
        }
    }
    usort($rows, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    $state = $rows ? 'ok' : ($store['days'] ? 'empty' : 'missing');
    return array('items' => array_slice($rows, 0, $max), 'state' => $state, 'at' => time(), 'days' => count($store['days']));
}

function s190_es_rank(array $events, int $max = 20): array
{
    $teams = array();
    foreach ($events as $e) {
        if ($e['state'] !== 'ft') {
            continue;
        }
        foreach (array(array('home', 'away'), array('away', 'home')) as [$us, $them]) {
            $id = $e[$us]['id'];
            $teams[$id] ??= array('team' => $e[$us], 'w' => 0, 'l' => 0, 'mw' => 0, 'ml' => 0, 'form' => array());
            $teams[$id][$e[$us]['win'] ? 'w' : 'l']++;
            $teams[$id]['mw'] += (int) $e[$us]['score'];
            $teams[$id]['ml'] += (int) $e[$them]['score'];
            if (count($teams[$id]['form']) < 5) {
                $teams[$id]['form'][] = $e[$us]['win'] ? 'W' : 'L';
            }
        }
    }
    uasort($teams, fn ($a, $b) => array($b['w'], $b['w'] / max(1, $b['w'] + $b['l']), $b['mw'] - $b['ml']) <=> array($a['w'], $a['w'] / max(1, $a['w'] + $a['l']), $a['mw'] - $a['ml']));
    return array_slice(array_values($teams), 0, $max);
}

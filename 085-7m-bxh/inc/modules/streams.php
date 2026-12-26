<?php
defined('ABSPATH') || exit;

const SVBX_SPORT_LABELS = [
    'football' => 'Bóng đá', 'basketball' => 'Bóng rổ', 'tennis' => 'Quần vợt', 'esports' => 'Esports',
    'volleyball' => 'Bóng chuyền', 'formula1' => 'F1', 'baseball' => 'Bóng chày', 'combat_sports' => 'Võ thuật',
    'rugby' => 'Rugby', 'american_football' => 'Bóng bầu dục',
];

const SVBX_STREAM_LIVE_CODES = ['LIVE', '1H', '2H', 'HT', 'ET', 'P'];

function svbx_can_play_stream(): bool {
    // A URL in the upstream schedule is not a playback licence.
    return (bool) apply_filters('svbx_stream_playback_authorized', false);
}

function svbx_stream_events(?array $feed): array {
    if (!$feed) {
        return [];
    }
    $hosts = (array) ($feed['hosts'] ?? []);
    $paths = (array) ($feed['image_paths'] ?? []);
    $url = static fn ($ref) => is_array($ref) && ($ref[0] ?? '') === 'u' && isset($hosts[$ref[1]]) ? $hosts[$ref[1]] . $ref[2] : '';
    $img = static function ($ref, string $kind) use ($hosts, $paths): string {
        if (!is_array($ref) || !isset($paths[$kind][$ref[0]])) {
            return '';
        }
        [$host, $dir] = $paths[$kind][$ref[0]];
        $file = (string) ($ref[1] ?? '');
        if (!isset($hosts[$host]) || $file === '' || strpbrk($file, '?#') !== false || preg_match('/%3[fF]/', $file)) {
            return '';
        }
        $origin = (string) $hosts[$host];
        if (in_array(basename($file), ['big_1792261121Jon3i.png', '1792261121Jon3i.png', '250px-Incheon_Heungkuk_Life_Pink_Spiders_logo.png'], true)) {
            return '';
        }
        return $origin . $dir . rawurlencode($file);
    };
    $resolve = static fn ($dict, $ref) => is_array($ref) ? $ref : (($dict[$ref] ?? null) ?: []);

    $events = [];
    foreach ((array) $feed['events'] as $e) {
        $e += (array) ($feed['defaults'] ?? []);
        $league = $resolve($feed['leagues'] ?? [], $e['lg'] ?? []);
        $home = $resolve($feed['teams'] ?? [], $e['tm']['h'] ?? []);
        $away = $resolve($feed['teams'] ?? [], $e['tm']['a'] ?? []);
        if ((int) ($e['ty'] ?? 1) !== 1 && preg_match('~phi tiêu|\bPDC\b~iu', implode(' ', [$home['name'] ?? '', $away['name'] ?? '', $league['name'] ?? '']))) {
            continue;
        }
        $streams = [];
        foreach ((array) ($e['bl'] ?? []) as $b) {
            $b = is_array($b) ? $b + ['name' => ''] : ['id' => (string) $b, 'name' => ''];
            $commentator = $resolve($feed['commentators'] ?? [], $b['id'] ?? '');
            $src = $url($b['pc'] ?? $b['hd'] ?? $b['sd'] ?? $b['mb'] ?? null);
            $streams[] = [
                'name' => ($b['name'] ?? '') ?: ($commentator['name'] ?? '') ?: 'BLV',
                'src' => $src,
                'mobile' => $url($b['mb'] ?? null) ?: $src,
            ];
        }
        $score = (array) ($e['sc']['ft'] ?? []);
        $status = (string) ($e['st'] ?? 'NS');
        $events[] = [
            'id' => (string) $e['id'],
            'sport' => (string) ($feed['types'][$e['ty'] ?? 1] ?? 'football'),
            'ts' => (int) ($e['ts'] ?? 0),
            'status' => $status,
            'minute' => (int) ($e['lt'] ?? 0),
            'live' => in_array($status, SVBX_STREAM_LIVE_CODES, true),
            'hot' => !empty($e['ht']) || !empty($e['hp']),
            'views' => (int) ($e['vw'] ?? 0),
            'league' => ['name' => (string) ($league['name'] ?? ''), 'logo' => $img($league['logo'] ?? null, 'league'), 'color' => (string) ($league['color'] ?? '')],
            'home' => ['name' => (string) ($home['name'] ?? ''), 'logo' => $img($home['logo'] ?? null, 'team')],
            'away' => ['name' => (string) ($away['name'] ?? ''), 'logo' => $img($away['logo'] ?? null, 'team')],
            'score' => count($score) === 2 && array_filter($score) ? array_map('intval', $score) : null,
            'streams' => $streams,
            'playable' => (bool) array_filter(array_column($streams, 'src')),
            'match' => null,
        ];
    }
    return $events;
}

function svbx_team_words(string $name): array {
    $words = preg_split('/[^a-z0-9]+/', strtolower(remove_accents(str_replace('&', ' and ', $name))), -1, PREG_SPLIT_NO_EMPTY);
    $stop = ['fc', 'cf', 'sc', 'afc', 'ac', 'cd', 'ud', 'sd', 'club', 'de', 'the', 'fk', 'sk', 'if', 'bk', 'calcio', 'ssc', 'sv', 'vfb', 'vfl', 'tsg', 'rc', 'as', 'us', 'cp', 'sporting', 'f'];
    return array_values(array_diff($words, $stop) ?: $words);
}

function svbx_team_same(string $a, string $b): bool {
    $wa = svbx_team_words($a);
    $wb = svbx_team_words($b);
    $ka = implode('', $wa);
    $kb = implode('', $wb);
    if ($ka === '' || $kb === '') {
        return false;
    }
    if ($ka === $kb || (min(strlen($ka), strlen($kb)) >= 5 && (str_contains($ka, $kb) || str_contains($kb, $ka)))) {
        return true;
    }
    [$short, $long] = count($wa) <= count($wb) ? [$wa, $wb] : [$wb, $wa];
    if (count($short) >= 2 && !array_diff($short, $long)) {
        return true;
    }
    similar_text($ka, $kb, $pct);
    return $pct >= 82;
}

function svbx_stream_fixtures(string $day): array {
    static $days = [];
    return $days[$day] ??= svbx_match_feed(svbx_feed_fixtures($day));
}

function svbx_stream_link(array $e): array {
    if ($e['sport'] !== 'football' || !$e['ts'] || !$e['away']['name']) {
        return $e;
    }
    $day = svbx_time($e['ts'], 'Y-m-d');
    foreach ([$day, svbx_day(-1, $day)] as $d) {
        $feed = svbx_stream_fixtures($d);
        foreach ($feed['matches'] as $m) {
            if (abs($m['ts'] - $e['ts']) > 3 * HOUR_IN_SECONDS) {
                continue;
            }
            if (!svbx_team_same($e['home']['name'], $m['home']['name']) || !svbx_team_same($e['away']['name'], $m['away']['name'])) {
                continue;
            }
            $league = $feed['leagues'][$m['lg']] ?? ['id' => $m['lg'], 'name' => $e['league']['name']];
            $e['match'] = $m;
            $e['home'] = ['name' => $m['home']['name'], 'logo' => svbx_img('teams', $m['home']['id'])];
            $e['away'] = ['name' => $m['away']['name'], 'logo' => svbx_img('teams', $m['away']['id'])];
            $e['league'] = ['name' => svbx_league_name($league), 'logo' => svbx_img('leagues', $m['lg'])] + $e['league'];
            return $e;
        }
    }
    return $e;
}

function svbx_stream_list(): array {
    static $events;
    if ($events !== null) {
        return $events;
    }
    $events = get_transient('svbx_streams');
    if (is_array($events)) {
        return $events;
    }

    $byId = [];
    foreach ([false, true] as $all) {
        foreach (svbx_stream_events(svbx_feed_streams($all)) as $e) {
            $byId[$e['id']] ??= $e;
        }
    }
    $events = array_map('svbx_stream_link', array_values($byId));
    usort($events, static fn ($a, $b) => [!$a['live'], !$a['playable'], !$a['hot'], $a['ts']] <=> [!$b['live'], !$b['playable'], !$b['hot'], $b['ts']]);

    $used = [];
    foreach ($events as &$e) {
        $slug = svbx_slug($e['home']['name'] . ($e['away']['name'] ? ' vs ' . $e['away']['name'] : '')) ?: $e['id'];
        if (isset($used[$slug])) {
            $slug .= '-' . svbx_time($e['ts'], 'd-m');
        }
        if (isset($used[$slug])) {
            $slug .= '-' . substr($e['id'], -6);
        }
        $used[$slug] = true;
        $e['slug'] = $slug;
    }
    unset($e);

    set_transient('svbx_streams', $events, 45);
    return $events;
}

function svbx_stream_find(string $key): ?array {
    foreach (svbx_stream_list() as $e) {
        if ($e['slug'] === $key || $e['id'] === $key) {
            return $e;
        }
    }
    return null;
}

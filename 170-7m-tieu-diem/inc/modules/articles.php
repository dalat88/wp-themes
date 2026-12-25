<?php
defined('ABSPATH') || exit;

function svtd_article_facts(int $league_id, int $match_id): ?array {
    $b = svtd_match_bundle($league_id, $match_id);
    return $b ? svtd_article_from($b) : null;
}

function svtd_article_from(array $b, ?array $odds = null): array {
    ['match' => $m, 'league' => $league, 'detail' => $d] = $b;
    $row = static fn ($x) => [
        'id' => $x['id'], 'ts' => $x['ts'], 'home' => $x['home'], 'away' => $x['away'],
        'gh' => is_numeric($x['gh']) ? (int) $x['gh'] : null, 'ga' => is_numeric($x['ga']) ? (int) $x['ga'] : null, 'code' => $x['sts'],
    ];
    $table = [];
    foreach ($d['standings'][0]['rows'] ?? [] as $r) {
        $table[(int) $r['team']['id']] = ['rk' => (int) $r['rk'], 'pl' => (int) $r['pl'], 'pts' => (int) $r['pts'], 'gd' => (int) $r['gd']];
    }
    $odds ??= (array) (svtd_feed_match($m['lg'], $m['id'])['odds'] ?? []);
    return [
        'lid' => $m['lg'], 'mid' => $m['id'], 'ts' => $m['ts'], 'state' => $m['state'] === 'upcoming' ? 'ns' : $m['state'],
        'score' => $m['has_score'] ? [(int) $m['gh'], (int) $m['ga'], $m['sts']] : null,
        'home' => $m['home'], 'away' => $m['away'], 'league' => svtd_league_name($league), 'round' => $m['round'] ? svtd_round_label($m['round']) : '', 'venue' => $m['venue'],
        'url' => svtd_url_match($m), 'league_url' => svtd_url_league($league), 'table_url' => svtd_url_league($league, 'standings'), 'odds_url' => svtd_url('odds'),
        'recent' => ['home' => array_map($row, $d['context']['home']['recent']), 'away' => array_map($row, $d['context']['away']['recent'])],
        'h2h' => array_map($row, $d['h2h']), 'table' => $table, 'books' => svtd_odds_compare($odds),
    ];
}

function svtd_article_fixture(string $ymd, int $match_id): ?array {
    $feed = svtd_match_feed(svtd_feed_fixtures($ymd));
    foreach ($feed['matches'] as $m) {
        if ($m['id'] === $match_id && isset($feed['leagues'][$m['lg']])) {
            $none = ['recent' => []];
            return svtd_article_from(['match' => $m, 'league' => $feed['leagues'][$m['lg']], 'detail' => ['context' => ['home' => $none, 'away' => $none], 'h2h' => [], 'standings' => []]], []) + ['lite' => true];
        }
    }
    return null;
}

function svtd_article_day(string $ymd): array {
    $feed = svtd_feed_odds($ymd);
    $rows = [];
    foreach (svtd_rows($feed['schema']['fixture_index'] ?? [], $feed['fixture_index'] ?? []) as $f) {
        if (!empty($feed['odds'][(string) $f['fid']]['v'][0])) {
            $rows[] = [(int) $f['fid'], (int) $f['lg'], (int) $f['ts']];
        }
    }
    return $rows;
}

add_filter('svtd_cover_match', static function ($m, $post_id) {
    $ref = svtd_post_match_ref((int) $post_id);
    $kick = (int) get_post_meta((int) $post_id, '_svtd_kick', true);
    if (!$ref || !$kick) {
        return $m;
    }
    $feed = svtd_match_feed(svtd_feed_fixtures(svtd_time($kick, 'Ymd')));
    foreach ($feed['matches'] as $x) {
        if ($x['id'] !== $ref[1]) {
            continue;
        }
        $league = $feed['leagues'][$x['lg']] ?? [];
        $side = static fn ($s) => ['name' => $x[$s]['name'], 'crest' => svtd_img('teams', ($x[$s]['logo'] ?? '') ?: $x[$s]['id'])];
        return [
            'kind' => str_starts_with(get_the_title($post_id), 'Soi kèo') ? 'Soi kèo' : 'Nhận định',
            'league' => trim(($league ? svtd_league_name($league) : '') . (!empty($x['round']) ? ' · ' . svtd_round_label((string) $x['round']) : ''), ' ·'),
            'time' => svtd_time($x['ts'], 'H:i'),
            'date' => svtd_time($x['ts'], 'd/m/Y'),
            'day' => svtd_time($x['ts'], 'd/m/Y'),
            'home' => $side('home'),
            'away' => $side('away'),
        ];
    }
    return $m;
}, 10, 2);

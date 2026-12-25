<?php
defined('ABSPATH') || exit;

function bzvi_article_facts(int $league_id, int $match_id): ?array
{
    $d = bzvi_match_detail($league_id, $match_id);
    return is_wp_error($d) ? null : bzvi_article_from($d);
}

function bzvi_article_from(array $d): array
{
    $m = $d['match'];
    $league = $m['league_info'];
    $table = array();
    foreach ($d['table'] as $r) {
        $table[(int) $r['team']['id']] = array('rk' => (int) $r['rk'], 'pl' => (int) $r['pl'], 'pts' => (int) $r['pts'], 'gd' => (int) $r['gd']);
    }
    $score = bzvi_score($m);
    return array(
        'lid' => (int) $m['league'], 'mid' => (int) $m['id'], 'ts' => (int) $m['ts'], 'state' => bzvi_state($m),
        'score' => $score ? array((int) $score[0], (int) $score[1], $m['code']) : null,
        'home' => $m['home'], 'away' => $m['away'], 'league' => $league['name'], 'round' => $m['round'] ? bzvi_round($m['round']) : '', 'venue' => (string) $m['venue'],
        'url' => bzvi_match_url($m), 'league_url' => bzvi_league_url($league), 'table_url' => bzvi_standings_url($league), 'odds_url' => bzvi_url('odds'),
        'recent' => array('home' => $d['context']['home']['recent'], 'away' => $d['context']['away']['recent']),
        'h2h' => $d['h2h'], 'table' => $table, 'books' => $d['books'],
    );
}

function bzvi_article_fixture(string $ymd, int $match_id): ?array
{
    $feed = bzvi_match_feed('fixtures/' . $ymd . '.json');
    foreach (is_wp_error($feed) ? array() : $feed['matches'] as $m) {
        if ($m['id'] === $match_id && isset($feed['leagues'][$m['league']])) {
            $m['league_info'] = $feed['leagues'][$m['league']];
            $none = array('recent' => array());
            return bzvi_article_from(array('match' => $m, 'context' => array('home' => $none, 'away' => $none), 'h2h' => array(), 'table' => array(), 'books' => array())) + array('lite' => true);
        }
    }
    return null;
}

function bzvi_article_day(string $ymd): array
{
    $odds = bzvi_odds($ymd);
    $rows = array();
    foreach (is_wp_error($odds) ? array() : $odds['groups'] as $g) {
        foreach ($g['matches'] as $m) {
            if (!empty($m['odds']['mw'][0])) {
                $rows[] = array((int) $m['id'], (int) $m['league'], (int) $m['ts']);
            }
        }
    }
    return $rows;
}

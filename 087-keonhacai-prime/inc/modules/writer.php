<?php
defined('ABSPATH') || exit;

const KNPR_LEAN = .04;
const KNPR_MIX = .3;
const KNPR_FORM_FIT = array(array(.79, .39), array(1.05, .34));

function knpr_dec(float $v, int $n = 1): string
{
    return str_replace('.', ',', (string) round($v, $n));
}

function knpr_pct(float $p): string
{
    return round($p * 100) . '%';
}

function knpr_balls(float $line): string
{
    $n = abs($line);
    $whole = (int) floor($n);
    $part = array('0' => '', '0.25' => '1/4', '0.5' => '1/2', '0.75' => '3/4')[(string) ($n - $whole)] ?? '';
    return match (true) {
        $n === 0.0 => 'đồng banh',
        $whole === 0 => $part . ' trái',
        $part === '' => $whole . ' trái',
        $part === '1/2' => $whole . ' trái rưỡi',
        default => $whole . ' ' . $part . ' trái',
    };
}

function knpr_signed(float $line): string
{
    return $line > 0 ? '+' . $line : ($line < 0 ? '−' . abs($line) : '0');
}

function knpr_article_record(array $rows, int $team, int $before, int $limit): array
{
    $rows = array_filter($rows, fn ($x) => $x['ts'] < $before && in_array($x['code'], array('FT', 'AET', 'PEN'), true) && $x['gh'] !== null);
    usort($rows, fn ($a, $b) => $b['ts'] <=> $a['ts']);
    $t = array('rows' => array_slice($rows, 0, $limit), 'n' => 0, 'w' => 0, 'd' => 0, 'l' => 0, 'gf' => 0, 'ga' => 0, 'clean' => 0, 'btts' => 0, 'over' => 0);
    foreach ($t['rows'] as $x) {
        [$gf, $ga] = $x['home']['id'] === $team ? array((int) $x['gh'], (int) $x['ga']) : array((int) $x['ga'], (int) $x['gh']);
        $t['n']++;
        $t['gf'] += $gf;
        $t['ga'] += $ga;
        $t[$gf > $ga ? 'w' : ($gf < $ga ? 'l' : 'd')]++;
        $t['clean'] += (int) ($ga === 0);
        $t['btts'] += (int) ($gf > 0 && $ga > 0);
        $t['over'] += (int) ($gf + $ga > 2);
    }
    return $t;
}

function knpr_brief_plain(array $f): array
{
    $side = array();
    foreach (array('home', 'away') as $s) {
        $id = (int) $f[$s]['id'];
        $side[$s] = array('id' => $id, 'name' => $f[$s]['name'], 'row' => $f['table'][$id] ?? null) + knpr_article_record($f['recent'][$s], $id, $f['ts'], 5);
    }
    return array('h' => $side['home'], 'a' => $side['away'], 'h2h' => empty($f['lite']) ? knpr_article_record($f['h2h'], $side['home']['id'], $f['ts'], 10) : null, 'at' => time())
        + array_diff_key($f, array('books' => 1, 'recent' => 1, 'table' => 1));
}

function knpr_brief(array $f)
{
    $mw = knpr_market_1x2($f['books']);
    $ah = knpr_market_line($f['books'], 'ah');
    $ou = knpr_market_line($f['books'], 'ou');
    if (!$mw || !$ah || !$ou || $mw[3] < 3 || $ah[3] < 2 || $ou[3] < 2) {
        return new WP_Error('knpr_brief', 'Chưa đủ giá để viết bài (cần 1X2, châu Á và tài xỉu từ nhiều nguồn).');
    }
    $known = knpr_brief_plain($f);
    [$h, $a] = array($known['h'], $known['a']);
    foreach (array($h, $a) as $t) {
        if ($t['n'] < 3) {
            return new WP_Error('knpr_brief', 'Chưa đủ 3 trận gần nhất của ' . $t['name'] . '.');
        }
    }

    $market = knpr_market_goals(array_slice($mw, 0, 3), $ou);
    $recent = array(($h['gf'] / $h['n'] + $a['ga'] / $a['n']) / 2, ($a['gf'] / $a['n'] + $h['ga'] / $h['n']) / 2);
    $goals = array();
    foreach (KNPR_FORM_FIT as $i => [$base, $slope]) {
        $goals[$i] = max(.15, $market[$i] + KNPR_MIX * ($recent[$i] - $base - $slope * $market[$i]));
    }
    $grid = knpr_grid(...$goals);
    $plain = knpr_grid(...$market);
    $cover = fn ($x, $y) => $x - $y + (float) $ah[0];
    $over = fn ($x, $y) => $x + $y - (float) $ou[0];
    $edge_ah = knpr_grid_side($grid, $cover) - knpr_grid_side($plain, $cover);
    $edge_ou = knpr_grid_side($grid, $over) - knpr_grid_side($plain, $over);
    $lean_ah = abs($edge_ah) < KNPR_LEAN ? '' : ($edge_ah > 0 ? 'home' : 'away');
    $lean_ou = abs($edge_ou) < KNPR_LEAN ? '' : ($edge_ou > 0 ? 'over' : 'under');

    $fair = knpr_fair(array_slice($mw, 0, 3));
    $fav = max($fair[0], $fair[2]) < .42 ? 0 : ($fair[0] > $fair[2] ? 1 : -1);
    $scores = array();
    foreach ($grid as $x => $row) {
        foreach ($row as $y => $p) {
            $scores[$x . '-' . $y] = $p;
        }
    }
    arsort($scores);
    $pick = (string) array_key_first($scores);
    foreach ($scores as $s => $p) {
        [$x, $y] = array_map('intval', explode('-', $s));
        $c = knpr_settle($cover($x, $y));
        $o = knpr_settle($over($x, $y));
        if (($fav === 0 || ($x <=> $y) === $fav) && ($lean_ah === '' || ($lean_ah === 'home' ? $c >= 0 : $c <= 0)) && ($lean_ou === '' || ($lean_ou === 'over' ? $o >= 0 : $o <= 0))) {
            $pick = $s;
            break;
        }
    }
    return array(
        'mw' => $mw, 'ah' => $ah, 'ou' => $ou, 'fair' => $fair, 'goals' => $goals, 'market_goals' => $market,
        'lean_ah' => $lean_ah, 'lean_ou' => $lean_ou, 'score' => $pick, 'top' => array_slice($scores, 0, 3, true),
    ) + $known;
}

function knpr_brief_keep(array $b, array $pick): array
{
    return array('score' => $pick['score'], 'lean_ah' => $pick['ah'] === array($b['ah'][0], $b['lean_ah']) ? $b['lean_ah'] : '', 'lean_ou' => $pick['ou'] === array($b['ou'][0], $b['lean_ou']) ? $b['lean_ou'] : '') + $b;
}

function knpr_h(string $text, int $level = 2): string
{
    return '<!-- wp:heading' . ($level === 2 ? '' : ' {"level":' . $level . '}') . " -->\n<h" . $level . ' class="wp-block-heading">' . esc_html($text) . '</h' . $level . ">\n<!-- /wp:heading -->\n\n";
}

function knpr_p(string ...$html): string
{
    $html = trim(implode(' ', array_filter(array_map('trim', $html), 'strlen')));
    return $html === '' ? '' : "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
}

function knpr_link(string $url, string $text): string
{
    return '<a href="' . esc_url($url) . '">' . esc_html($text) . '</a>';
}

function knpr_txt_handicap(array $b): string
{
    $line = (float) $b['ah'][0];
    return $line === 0.0 ? 'hai đội đá đồng banh' : $b[$line < 0 ? 'h' : 'a']['name'] . ' chấp ' . knpr_balls($line);
}

function knpr_txt_lean_ah(array $b): string
{
    if ($b['lean_ah'] === '') {
        return '';
    }
    $home = $b['lean_ah'] === 'home';
    return $b[$home ? 'h' : 'a']['name'] . ' ' . knpr_signed((float) $b['ah'][0] * ($home ? 1 : -1));
}

function knpr_txt_lean_ou(array $b): string
{
    return $b['lean_ou'] === '' ? '' : ($b['lean_ou'] === 'over' ? 'Tài ' : 'Xỉu ') . $b['ou'][0];
}

function knpr_voice(): array
{
    static $voice = null;
    return $voice ??= knpr_content_json('voice.json');
}

function knpr_voice_with(array $c, array $extra): array
{
    foreach ($extra as $k => $v) {
        $c['t']['{' . $k . '}'] = (string) $v;
    }
    return $c;
}

function knpr_voice_pick(array $list, string $seed, int $idx, int $shift = 0): mixed
{
    $n = count($list);
    $h = crc32($seed);
    for ($step = 1 + $h % $n; ; $step++) {
        [$a, $b] = array($step, $n);
        while ($b) {
            [$a, $b] = array($b, $a % $b);
        }
        if ($a === 1) {
            return $list[($h + $shift + $idx * $step) % $n];
        }
    }
}

function knpr_voice_text(string $key, array $c, string $salt = ''): string
{
    $list = array_values((array) (knpr_voice()[$key] ?? array()));
    $out = array();
    foreach ($list && is_array($list[0]) ? $list : array($list) as $i => $slot) {
        if ($slot = array_values((array) $slot)) {
            $out[] = (string) knpr_voice_pick($slot, $key . '|' . $i, $c['idx'], $salt === 'a' ? intdiv(count($slot), 2) : 0);
        }
    }
    return strtr(implode(' ', $out), $c['t']);
}

function knpr_voice_html(string $key, array $c, string $salt = ''): string
{
    return strtr(esc_html(knpr_voice_text($key, $c, $salt)), $c['links']);
}

function knpr_voice_compare(array $b, array $c): string
{
    if (!$b['h']['n'] || !$b['a']['n']) {
        return knpr_voice_html('compare.unknown', $c);
    }
    $points = fn ($t) => (3 * $t['w'] + $t['d']) / $t['n'];
    $gap = $points($b['h']) - $points($b['a']);
    [$better, $worse] = $gap > 0 ? array($b['h'], $b['a']) : array($b['a'], $b['h']);
    return abs($gap) < .4
        ? knpr_voice_html('compare.even', $c)
        : knpr_voice_html('compare.gap', knpr_voice_with($c, array('better' => $better['name'], 'worse' => $worse['name'], 'better_ppg' => knpr_dec($points($better)), 'worse_ppg' => knpr_dec($points($worse)))));
}

function knpr_voice_form(array $b, array $c, string $s): string
{
    $t = $b[$s];
    $c = knpr_voice_with($c, array('team' => $t['name'], 'n' => $t['n']));
    if (!$t['n']) {
        return knpr_voice_html('form.none', $c, $s);
    }
    $parts = array_filter(array('thắng' => $t['w'], 'hòa' => $t['d'], 'thua' => $t['l']));
    $c = knpr_voice_with($c, array(
        'record' => implode(', ', array_map(fn ($k, $n) => $k . ' ' . $n, array_keys($parts), $parts)),
        'gf' => $t['gf'], 'ga' => $t['ga'], 'gf_avg' => knpr_dec($t['gf'] / $t['n']), 'ga_avg' => knpr_dec($t['ga'] / $t['n']),
        'clean' => $t['clean'], 'btts' => $t['btts'], 'over' => $t['over'],
    ));
    $x = $t['rows'][0];
    $home = $x['home']['id'] === $t['id'];
    [$f, $g] = $home ? array((int) $x['gh'], (int) $x['ga']) : array((int) $x['ga'], (int) $x['gh']);
    $last = knpr_voice_with($c, array('score' => $f . '-' . $g, 'opponent' => $x[$home ? 'away' : 'home']['name'], 'side' => $home ? 'sân nhà' : 'sân khách', 'last_date' => knpr_time((int) $x['ts'], 'd/m')));
    $note = match (true) {
        $t['w'] === $t['n'] => 'allwin',
        $t['l'] === 0 => 'unbeaten',
        $t['w'] === 0 => 'winless',
        $t['clean'] >= 3 => 'clean',
        $t['btts'] >= $t['n'] - 1 => 'btts',
        $t['over'] >= $t['n'] - 1 => 'over',
        $t['over'] === 0 => 'noover',
        $t['over'] <= 1 => 'low',
        default => 'plain',
    };
    return knpr_p(
        knpr_voice_html('form.record', $c, $s),
        knpr_voice_html('form.last.' . ($f > $g ? 'win' : ($f < $g ? 'loss' : 'draw')), $last, $s),
        knpr_voice_html('form.note.' . $note, $c, $s)
    );
}

function knpr_voice_h2h(array $b, array $c): string
{
    $x = $b['h2h'];
    if ($x === null || !$x['n']) {
        return knpr_p(knpr_voice_html($x === null ? 'h2h.pending' : 'h2h.none', $c));
    }
    $last = $x['rows'][0];
    $c = knpr_voice_with($c, array(
        'n' => $x['n'], 'hw' => $x['w'], 'd' => $x['d'], 'aw' => $x['l'], 'btts' => $x['btts'], 'avg_goals' => knpr_dec(($x['gf'] + $x['ga']) / $x['n']),
        'last_home' => $last['home']['name'], 'last_away' => $last['away']['name'], 'last_score' => $last['gh'] . '-' . $last['ga'], 'last_date' => knpr_time((int) $last['ts'], 'd/m/Y'),
    ));
    $tail = match (true) {
        $b['ts'] - $last['ts'] > 2 * YEAR_IN_SECONDS => knpr_voice_html('h2h.old', $c),
        $x['n'] < 4 => knpr_voice_html('h2h.few', $c),
        default => '',
    };
    return knpr_p(knpr_voice_html($x['n'] === 1 ? 'h2h.one' : 'h2h.many', $c), $tail);
}

function knpr_voice_table(array $b, array $c): string
{
    [$h, $a] = array($b['h'], $b['a']);
    if (!$h['row'] || !$a['row'] || !$h['row']['pl'] || !$a['row']['pl']) {
        return empty($b['lite']) ? '' : knpr_h(knpr_voice_text('table.head', $c)) . knpr_p(knpr_voice_html('table.lite', $c));
    }
    $row = fn ($t, $s) => knpr_voice_html('table.row', knpr_voice_with($c, array('team' => $t['name'], 'rk' => $t['row']['rk'], 'pts' => $t['row']['pts'], 'pl' => $t['row']['pl'], 'gd' => sprintf('%+d', $t['row']['gd']))), $s);
    $gap = abs($h['row']['pts'] - $a['row']['pts']);
    return knpr_h(knpr_voice_text('table.head', $c))
        . knpr_p($row($h, 'h'), $row($a, 'a'), $gap === 0 ? knpr_voice_html('table.equal', $c) : knpr_voice_html('table.gap', knpr_voice_with($c, array('gap' => $gap))))
        . knpr_p(knpr_voice_html('table.more', $c));
}

function knpr_voice_rule(array $b, array $c): string
{
    $line = (float) $b['ah'][0];
    $n = (int) floor(abs($line));
    $c = knpr_voice_with($c, array('side' => $b[$line < 0 ? 'h' : 'a']['name'], 'n' => $n, 'n1' => $n + 1));
    return knpr_voice_html('ah.rule.' . ($line === 0.0 ? 'zero' : match (abs($line) - $n) {
        .5 => 'half',
        .25 => $n === 0 ? 'quarterzero' : 'quarter',
        .75 => 'threequarter',
        default => 'whole',
    }), $c);
}

function knpr_voice_odds(array $b, array $c): string
{
    if (!isset($b['mw'])) {
        return knpr_h(knpr_voice_text('noodds.head', $c))
            . knpr_p(knpr_voice_html('noodds.body', $c))
            . knpr_h(knpr_voice_text('noodds.ah.head', $c), 3) . knpr_p(knpr_voice_html('noodds.ah', $c))
            . knpr_h(knpr_voice_text('noodds.ou.head', $c), 3) . knpr_p(knpr_voice_html('noodds.ou', $c));
    }
    [$mg, $g] = array($b['market_goals'], $b['goals']);
    $fav = $b['fair'][0] >= $b['fair'][2] ? 0 : 2;
    $c = knpr_voice_with($c, array(
        'handicap' => knpr_txt_handicap($b), 'ou' => $b['ou'][0],
        'market_diff' => knpr_dec(abs($mg[0] - $mg[1])), 'model_diff' => knpr_dec(abs($g[0] - $g[1])), 'model_side' => $b[$g[0] >= $g[1] ? 'h' : 'a']['name'], 'pick_ah' => knpr_txt_lean_ah($b),
        'market_total' => knpr_dec(array_sum($mg)), 'model_total' => knpr_dec(array_sum($g)), 'pick_ou' => knpr_txt_lean_ou($b),
        'h_over' => $b['h']['over'], 'h_n' => $b['h']['n'], 'a_over' => $b['a']['over'], 'a_n' => $b['a']['n'],
        'ph' => knpr_pct($b['fair'][0]), 'pd' => knpr_pct($b['fair'][1]), 'pa' => knpr_pct($b['fair'][2]),
        'fav' => $b[$fav === 0 ? 'h' : 'a']['name'], 'rest_pct' => knpr_pct(1 - $b['fair'][$fav]),
        'at' => knpr_time($b['at'], 'H:i d/m/Y'), 'books' => (int) $b['mw'][3],
    ));
    $mw = $b['fair'][$fav] < .42 ? 'even' : ($b['fair'][$fav] > .62 ? 'strong' : 'fav');
    return knpr_h(knpr_voice_text('odds.head', $c))
        . knpr_h(knpr_voice_text('ah.head', $c), 3) . knpr_p(knpr_voice_rule($b, $c), knpr_voice_html($b['lean_ah'] === '' ? 'ah.lean.none' : 'ah.lean.some', $c))
        . knpr_h(knpr_voice_text('ou.head', $c), 3) . knpr_p(knpr_voice_html('ou.body', $c), knpr_voice_html($b['lean_ou'] === '' ? 'ou.lean.none' : 'ou.lean.some', $c), knpr_voice_html('ou.teams', $c))
        . knpr_h(knpr_voice_text('mw.head', $c), 3) . knpr_p(knpr_voice_html('mw.body', $c), knpr_voice_html('mw.' . $mw, $c))
        . knpr_p('<em>' . knpr_voice_html('odds.note', $c) . '</em>');
}

function knpr_voice_scenario(array $b, array $c): string
{
    if (isset($b['mw'])) {
        $total = array_sum($b['goals']);
        $key = $total >= 2.8 ? 'scenario.open' : ($total < 2.3 ? 'scenario.tight' : 'scenario.mid');
        $c = knpr_voice_with($c, array('model_total' => knpr_dec($total), 'h_goals' => knpr_dec($b['goals'][0]), 'a_goals' => knpr_dec($b['goals'][1])));
    } elseif ($b['h']['n'] && $b['a']['n']) {
        $key = 'scenario.plain';
        $c = knpr_voice_with($c, array('h_gf_avg' => knpr_dec($b['h']['gf'] / $b['h']['n']), 'h_ga_avg' => knpr_dec($b['h']['ga'] / $b['h']['n']), 'a_gf_avg' => knpr_dec($b['a']['gf'] / $b['a']['n']), 'a_ga_avg' => knpr_dec($b['a']['ga'] / $b['a']['n'])));
    } else {
        $key = 'scenario.unknown';
    }
    return knpr_h(knpr_voice_text('scenario.head', $c)) . knpr_p(knpr_voice_html($key, $c));
}

function knpr_write(string $type, array $b, int $idx): array
{
    $odds = $type === 'soi-keo';
    $label = $odds ? 'Soi kèo' : 'Nhận định';
    [$h, $a] = array($b['h']['name'], $b['a']['name']);
    $vs = $h . ' vs ' . $a;
    $priced = isset($b['mw']);
    $line = $priced ? knpr_txt_handicap($b) . ', mốc tài xỉu ' . $b['ou'][0] : '';
    $score = $priced ? $h . ' ' . $b['score'] . ' ' . $a : '';
    $c = knpr_voice_with(
        array('idx' => $idx, 't' => array(), 'links' => array(
            '{league_link}' => knpr_link($b['league_url'], $b['league']),
            '{match_link}' => knpr_link($b['url'], $vs),
            '{table_link}' => knpr_link($b['table_url'], 'bảng xếp hạng ' . $b['league']),
            '{odds_link}' => knpr_link($b['odds_url'], 'tỷ lệ kèo hôm nay'),
            '{score_line}' => '<strong>' . esc_html($score) . '</strong>',
        )),
        array(
            'home' => $h, 'away' => $a, 'vs' => $vs, 'league' => $b['league'], 'stage' => $b['round'] ?: $b['league'], 'label' => $label, 'line' => $line, 'venue' => $b['venue'],
            'hour' => knpr_time($b['ts'], 'H') . 'h' . knpr_time($b['ts'], 'i'), 'day' => knpr_time($b['ts'], 'd/m'), 'date' => knpr_time($b['ts'], 'd/m/Y'), 'dmy' => knpr_time($b['ts'], 'd-m-Y'),
        )
    );
    $c['t']['{score_line}'] = $score;

    $out = knpr_p(knpr_voice_html($b['venue'] ? 'intro.top' : 'intro.novenue', $c), knpr_voice_html('intro.open', $c))
        . knpr_p(
            $priced ? knpr_voice_html('snapshot.priced', knpr_voice_with($c, array('mw_h' => $b['mw'][0], 'mw_d' => $b['mw'][1], 'mw_a' => $b['mw'][2]))) : knpr_voice_html('snapshot.plain', $c),
            knpr_voice_compare($b, $c)
        );
    $known = $b['h']['n'] && $b['a']['n'];
    $parts = array(
        'context' => knpr_h(knpr_voice_text('context.head', $c)) . knpr_p(knpr_voice_html('context.body', $c), knpr_voice_html($b['venue'] ? 'context.venue' : 'context.novenue', $c)),
        'odds' => knpr_voice_odds($b, $c),
        'form' => knpr_h(knpr_voice_text('form.head', $c)) . ($known ? knpr_p(knpr_voice_html('form.intro', $c)) : '')
            . knpr_h(knpr_voice_text('form.team', knpr_voice_with($c, array('team' => $h)), 'h'), 3) . knpr_voice_form($b, $c, 'h')
            . knpr_h(knpr_voice_text('form.team', knpr_voice_with($c, array('team' => $a)), 'a'), 3) . knpr_voice_form($b, $c, 'a'),
        'h2h' => knpr_h(knpr_voice_text('h2h.head', $c)) . knpr_voice_h2h($b, $c),
        'table' => knpr_voice_table($b, $c),
        'scenario' => knpr_voice_scenario($b, $c),
        'squad' => knpr_h(knpr_voice_text('squad.head', $c)) . knpr_p(knpr_voice_html('squad.body', $c)),
    );
    $orders = (array) (knpr_voice()['order.' . $type] ?? array());
    foreach ($orders ? knpr_voice_pick(array_values($orders), 'order.' . $type, $idx) : array_keys($parts) as $key) {
        $out .= $parts[$key] ?? '';
    }

    if ($priced) {
        $said = implode(', ', array_filter(array(knpr_txt_lean_ah($b), knpr_txt_lean_ou($b))));
        $c = knpr_voice_with($c, array('h_goals' => knpr_dec($b['goals'][0], 2), 'a_goals' => knpr_dec($b['goals'][1], 2), 'said' => $said, 'top3' => implode(', ', array_map(fn ($s, $p) => $s . ' (' . knpr_pct($p) . ')', array_keys($b['top']), $b['top']))));
        $out .= knpr_h(knpr_voice_text('predict.head', $c))
            . knpr_p(knpr_voice_html('predict.pick', $c), knpr_voice_html('predict.model', $c), $said !== '' && $b['score'] !== array_key_first($b['top']) ? knpr_voice_html('predict.agree', $c) : '')
            . knpr_p(knpr_voice_html('predict.caution', $c));
    }

    $out .= knpr_h(knpr_voice_text('faq.head', $c))
        . knpr_h(knpr_voice_text('faq.when.q', $c), 3) . knpr_p(knpr_voice_html($b['venue'] ? 'faq.when.venue' : 'faq.when.a', $c))
        . ($priced
            ? knpr_h(knpr_voice_text('faq.odds.q', $c), 3) . knpr_p(knpr_voice_html('faq.odds.a', $c))
                . knpr_h(knpr_voice_text('faq.score.q', $c), 3) . knpr_p(knpr_voice_html('faq.score.a', $c))
            : '')
        . knpr_h(knpr_voice_text('faq.where.q', $c), 3) . knpr_p(knpr_voice_html('faq.where.a', $c))
        . knpr_h(knpr_voice_text('close.head', $c)) . knpr_p(knpr_voice_html('close.body', $c)) . knpr_p('<em>' . knpr_voice_html('close.responsible', $c) . '</em>');

    $state = $priced ? 'priced' : 'plain';
    return array(
        'title' => knpr_voice_text('title.' . $type, $c),
        'slug' => sanitize_title(knpr_voice_text('slug.' . $type, $c)),
        'excerpt' => knpr_voice_text('lead.' . $type . '.' . $state, $c),
        'tags' => array($b['league']),
        'seo_title' => knpr_voice_text('seo.' . $type, $c) . ' | Kèo Nhà Cái Prime',
        'desc' => wp_html_excerpt(knpr_voice_text('desc.' . $state, $c), 158, '…'),
        'kw' => ($odds ? 'soi kèo ' : 'nhận định ') . $vs . ', ' . ($odds ? 'kèo ' : 'dự đoán ') . $vs . ', tỷ lệ kèo ' . $vs,
        'content' => trim($out),
        'pick' => $priced ? array('ah' => array($b['ah'][0], $b['lean_ah']), 'ou' => array($b['ou'][0], $b['lean_ou']), 'score' => $b['score'], 'at' => $b['at'], 'ts' => $b['ts']) : '',
    );
}

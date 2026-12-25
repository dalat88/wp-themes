<?php
defined('ABSPATH') || exit;

const UTLI_LEAN = .04;
const UTLI_MIX = .3;
const UTLI_FORM_FIT = array(array(.79, .39), array(1.05, .34));

function utli_dec(float $v, int $n = 1): string
{
    return str_replace('.', ',', (string) round($v, $n));
}

function utli_pct(float $p): string
{
    return round($p * 100) . '%';
}

function utli_balls(float $line): string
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

function utli_signed(float $line): string
{
    return $line > 0 ? '+' . $line : ($line < 0 ? '−' . abs($line) : '0');
}

function utli_article_record(array $rows, int $team, int $before, int $limit): array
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

function utli_brief_plain(array $f): array
{
    $side = array();
    foreach (array('home', 'away') as $s) {
        $id = (int) $f[$s]['id'];
        $side[$s] = array('id' => $id, 'name' => $f[$s]['name'], 'row' => $f['table'][$id] ?? null) + utli_article_record($f['recent'][$s], $id, $f['ts'], 5);
    }
    return array('h' => $side['home'], 'a' => $side['away'], 'h2h' => empty($f['lite']) ? utli_article_record($f['h2h'], $side['home']['id'], $f['ts'], 10) : null, 'at' => time())
        + array_diff_key($f, array('books' => 1, 'recent' => 1, 'table' => 1));
}

function utli_brief(array $f)
{
    $mw = utli_market_1x2($f['books']);
    $ah = utli_market_line($f['books'], 'ah');
    $ou = utli_market_line($f['books'], 'ou');
    if (!$mw || !$ah || !$ou || $mw[3] < 3 || $ah[3] < 2 || $ou[3] < 2) {
        return new WP_Error('utli_brief', 'Chưa đủ giá để viết bài (cần 1X2, châu Á và tài xỉu từ nhiều nguồn).');
    }
    $known = utli_brief_plain($f);
    [$h, $a] = array($known['h'], $known['a']);
    foreach (array($h, $a) as $t) {
        if ($t['n'] < 3) {
            return new WP_Error('utli_brief', 'Chưa đủ 3 trận gần nhất của ' . $t['name'] . '.');
        }
    }

    $market = utli_market_goals(array_slice($mw, 0, 3), $ou);
    $recent = array(($h['gf'] / $h['n'] + $a['ga'] / $a['n']) / 2, ($a['gf'] / $a['n'] + $h['ga'] / $h['n']) / 2);
    $goals = array();
    foreach (UTLI_FORM_FIT as $i => [$base, $slope]) {
        $goals[$i] = max(.15, $market[$i] + UTLI_MIX * ($recent[$i] - $base - $slope * $market[$i]));
    }
    $grid = utli_grid(...$goals);
    $plain = utli_grid(...$market);
    $cover = fn ($x, $y) => $x - $y + (float) $ah[0];
    $over = fn ($x, $y) => $x + $y - (float) $ou[0];
    $edge_ah = utli_grid_side($grid, $cover) - utli_grid_side($plain, $cover);
    $edge_ou = utli_grid_side($grid, $over) - utli_grid_side($plain, $over);
    $lean_ah = abs($edge_ah) < UTLI_LEAN ? '' : ($edge_ah > 0 ? 'home' : 'away');
    $lean_ou = abs($edge_ou) < UTLI_LEAN ? '' : ($edge_ou > 0 ? 'over' : 'under');

    $fair = utli_fair(array_slice($mw, 0, 3));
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
        $c = utli_settle($cover($x, $y));
        $o = utli_settle($over($x, $y));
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

function utli_brief_keep(array $b, array $pick): array
{
    return array('score' => $pick['score'], 'lean_ah' => $pick['ah'] === array($b['ah'][0], $b['lean_ah']) ? $b['lean_ah'] : '', 'lean_ou' => $pick['ou'] === array($b['ou'][0], $b['lean_ou']) ? $b['lean_ou'] : '') + $b;
}

function utli_h(string $text, int $level = 2): string
{
    return '<!-- wp:heading' . ($level === 2 ? '' : ' {"level":' . $level . '}') . " -->\n<h" . $level . ' class="wp-block-heading">' . esc_html($text) . '</h' . $level . ">\n<!-- /wp:heading -->\n\n";
}

function utli_p(string ...$html): string
{
    $html = trim(implode(' ', array_filter(array_map('trim', $html), 'strlen')));
    return $html === '' ? '' : "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->\n\n";
}

function utli_link(string $url, string $text): string
{
    return '<a href="' . esc_url($url) . '">' . esc_html($text) . '</a>';
}

function utli_txt_handicap(array $b): string
{
    $line = (float) $b['ah'][0];
    return $line === 0.0 ? 'hai đội đá đồng banh' : $b[$line < 0 ? 'h' : 'a']['name'] . ' chấp ' . utli_balls($line);
}

function utli_txt_lean_ah(array $b): string
{
    if ($b['lean_ah'] === '') {
        return '';
    }
    $home = $b['lean_ah'] === 'home';
    return $b[$home ? 'h' : 'a']['name'] . ' ' . utli_signed((float) $b['ah'][0] * ($home ? 1 : -1));
}

function utli_txt_lean_ou(array $b): string
{
    return $b['lean_ou'] === '' ? '' : ($b['lean_ou'] === 'over' ? 'Tài ' : 'Xỉu ') . $b['ou'][0];
}

function utli_voice(): array
{
    static $voice = null;
    return $voice ??= utli_content_json('voice.json');
}

function utli_voice_with(array $c, array $extra): array
{
    foreach ($extra as $k => $v) {
        $c['t']['{' . $k . '}'] = (string) $v;
    }
    return $c;
}

function utli_voice_pick(array $list, string $seed, int $idx, int $shift = 0): mixed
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

function utli_voice_text(string $key, array $c, string $salt = ''): string
{
    $list = array_values((array) (utli_voice()[$key] ?? array()));
    $out = array();
    foreach ($list && is_array($list[0]) ? $list : array($list) as $i => $slot) {
        if ($slot = array_values((array) $slot)) {
            $out[] = (string) utli_voice_pick($slot, $key . '|' . $i, $c['idx'], $salt === 'a' ? intdiv(count($slot), 2) : 0);
        }
    }
    return strtr(implode(' ', $out), $c['t']);
}

function utli_voice_html(string $key, array $c, string $salt = ''): string
{
    return strtr(esc_html(utli_voice_text($key, $c, $salt)), $c['links']);
}

function utli_voice_compare(array $b, array $c): string
{
    if (!$b['h']['n'] || !$b['a']['n']) {
        return utli_voice_html('compare.unknown', $c);
    }
    $points = fn ($t) => (3 * $t['w'] + $t['d']) / $t['n'];
    $gap = $points($b['h']) - $points($b['a']);
    [$better, $worse] = $gap > 0 ? array($b['h'], $b['a']) : array($b['a'], $b['h']);
    return abs($gap) < .4
        ? utli_voice_html('compare.even', $c)
        : utli_voice_html('compare.gap', utli_voice_with($c, array('better' => $better['name'], 'worse' => $worse['name'], 'better_ppg' => utli_dec($points($better)), 'worse_ppg' => utli_dec($points($worse)))));
}

function utli_voice_form(array $b, array $c, string $s): string
{
    $t = $b[$s];
    $c = utli_voice_with($c, array('team' => $t['name'], 'n' => $t['n']));
    if (!$t['n']) {
        return utli_voice_html('form.none', $c, $s);
    }
    $parts = array_filter(array('thắng' => $t['w'], 'hòa' => $t['d'], 'thua' => $t['l']));
    $c = utli_voice_with($c, array(
        'record' => implode(', ', array_map(fn ($k, $n) => $k . ' ' . $n, array_keys($parts), $parts)),
        'gf' => $t['gf'], 'ga' => $t['ga'], 'gf_avg' => utli_dec($t['gf'] / $t['n']), 'ga_avg' => utli_dec($t['ga'] / $t['n']),
        'clean' => $t['clean'], 'btts' => $t['btts'], 'over' => $t['over'],
    ));
    $x = $t['rows'][0];
    $home = $x['home']['id'] === $t['id'];
    [$f, $g] = $home ? array((int) $x['gh'], (int) $x['ga']) : array((int) $x['ga'], (int) $x['gh']);
    $last = utli_voice_with($c, array('score' => $f . '-' . $g, 'opponent' => $x[$home ? 'away' : 'home']['name'], 'side' => $home ? 'sân nhà' : 'sân khách', 'last_date' => utli_time((int) $x['ts'], 'd/m')));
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
    return utli_p(
        utli_voice_html('form.record', $c, $s),
        utli_voice_html('form.last.' . ($f > $g ? 'win' : ($f < $g ? 'loss' : 'draw')), $last, $s),
        utli_voice_html('form.note.' . $note, $c, $s)
    );
}

function utli_voice_h2h(array $b, array $c): string
{
    $x = $b['h2h'];
    if ($x === null || !$x['n']) {
        return utli_p(utli_voice_html($x === null ? 'h2h.pending' : 'h2h.none', $c));
    }
    $last = $x['rows'][0];
    $c = utli_voice_with($c, array(
        'n' => $x['n'], 'hw' => $x['w'], 'd' => $x['d'], 'aw' => $x['l'], 'btts' => $x['btts'], 'avg_goals' => utli_dec(($x['gf'] + $x['ga']) / $x['n']),
        'last_home' => $last['home']['name'], 'last_away' => $last['away']['name'], 'last_score' => $last['gh'] . '-' . $last['ga'], 'last_date' => utli_time((int) $last['ts'], 'd/m/Y'),
    ));
    $tail = match (true) {
        $b['ts'] - $last['ts'] > 2 * YEAR_IN_SECONDS => utli_voice_html('h2h.old', $c),
        $x['n'] < 4 => utli_voice_html('h2h.few', $c),
        default => '',
    };
    return utli_p(utli_voice_html($x['n'] === 1 ? 'h2h.one' : 'h2h.many', $c), $tail);
}

function utli_voice_table(array $b, array $c): string
{
    [$h, $a] = array($b['h'], $b['a']);
    if (!$h['row'] || !$a['row'] || !$h['row']['pl'] || !$a['row']['pl']) {
        return empty($b['lite']) ? '' : utli_h(utli_voice_text('table.head', $c)) . utli_p(utli_voice_html('table.lite', $c));
    }
    $row = fn ($t, $s) => utli_voice_html('table.row', utli_voice_with($c, array('team' => $t['name'], 'rk' => $t['row']['rk'], 'pts' => $t['row']['pts'], 'pl' => $t['row']['pl'], 'gd' => sprintf('%+d', $t['row']['gd']))), $s);
    $gap = abs($h['row']['pts'] - $a['row']['pts']);
    return utli_h(utli_voice_text('table.head', $c))
        . utli_p($row($h, 'h'), $row($a, 'a'), $gap === 0 ? utli_voice_html('table.equal', $c) : utli_voice_html('table.gap', utli_voice_with($c, array('gap' => $gap))))
        . utli_p(utli_voice_html('table.more', $c));
}

function utli_voice_rule(array $b, array $c): string
{
    $line = (float) $b['ah'][0];
    $n = (int) floor(abs($line));
    $c = utli_voice_with($c, array('side' => $b[$line < 0 ? 'h' : 'a']['name'], 'n' => $n, 'n1' => $n + 1));
    return utli_voice_html('ah.rule.' . ($line === 0.0 ? 'zero' : match (abs($line) - $n) {
        .5 => 'half',
        .25 => $n === 0 ? 'quarterzero' : 'quarter',
        .75 => 'threequarter',
        default => 'whole',
    }), $c);
}

function utli_voice_odds(array $b, array $c): string
{
    if (!isset($b['mw'])) {
        return utli_h(utli_voice_text('noodds.head', $c))
            . utli_p(utli_voice_html('noodds.body', $c))
            . utli_h(utli_voice_text('noodds.ah.head', $c), 3) . utli_p(utli_voice_html('noodds.ah', $c))
            . utli_h(utli_voice_text('noodds.ou.head', $c), 3) . utli_p(utli_voice_html('noodds.ou', $c));
    }
    [$mg, $g] = array($b['market_goals'], $b['goals']);
    $fav = $b['fair'][0] >= $b['fair'][2] ? 0 : 2;
    $c = utli_voice_with($c, array(
        'handicap' => utli_txt_handicap($b), 'ou' => $b['ou'][0],
        'market_diff' => utli_dec(abs($mg[0] - $mg[1])), 'model_diff' => utli_dec(abs($g[0] - $g[1])), 'model_side' => $b[$g[0] >= $g[1] ? 'h' : 'a']['name'], 'pick_ah' => utli_txt_lean_ah($b),
        'market_total' => utli_dec(array_sum($mg)), 'model_total' => utli_dec(array_sum($g)), 'pick_ou' => utli_txt_lean_ou($b),
        'h_over' => $b['h']['over'], 'h_n' => $b['h']['n'], 'a_over' => $b['a']['over'], 'a_n' => $b['a']['n'],
        'ph' => utli_pct($b['fair'][0]), 'pd' => utli_pct($b['fair'][1]), 'pa' => utli_pct($b['fair'][2]),
        'fav' => $b[$fav === 0 ? 'h' : 'a']['name'], 'rest_pct' => utli_pct(1 - $b['fair'][$fav]),
        'at' => utli_time($b['at'], 'H:i d/m/Y'), 'books' => (int) $b['mw'][3],
    ));
    $mw = $b['fair'][$fav] < .42 ? 'even' : ($b['fair'][$fav] > .62 ? 'strong' : 'fav');
    return utli_h(utli_voice_text('odds.head', $c))
        . utli_h(utli_voice_text('ah.head', $c), 3) . utli_p(utli_voice_rule($b, $c), utli_voice_html($b['lean_ah'] === '' ? 'ah.lean.none' : 'ah.lean.some', $c))
        . utli_h(utli_voice_text('ou.head', $c), 3) . utli_p(utli_voice_html('ou.body', $c), utli_voice_html($b['lean_ou'] === '' ? 'ou.lean.none' : 'ou.lean.some', $c), utli_voice_html('ou.teams', $c))
        . utli_h(utli_voice_text('mw.head', $c), 3) . utli_p(utli_voice_html('mw.body', $c), utli_voice_html('mw.' . $mw, $c))
        . utli_p('<em>' . utli_voice_html('odds.note', $c) . '</em>');
}

function utli_voice_scenario(array $b, array $c): string
{
    if (isset($b['mw'])) {
        $total = array_sum($b['goals']);
        $key = $total >= 2.8 ? 'scenario.open' : ($total < 2.3 ? 'scenario.tight' : 'scenario.mid');
        $c = utli_voice_with($c, array('model_total' => utli_dec($total), 'h_goals' => utli_dec($b['goals'][0]), 'a_goals' => utli_dec($b['goals'][1])));
    } elseif ($b['h']['n'] && $b['a']['n']) {
        $key = 'scenario.plain';
        $c = utli_voice_with($c, array('h_gf_avg' => utli_dec($b['h']['gf'] / $b['h']['n']), 'h_ga_avg' => utli_dec($b['h']['ga'] / $b['h']['n']), 'a_gf_avg' => utli_dec($b['a']['gf'] / $b['a']['n']), 'a_ga_avg' => utli_dec($b['a']['ga'] / $b['a']['n'])));
    } else {
        $key = 'scenario.unknown';
    }
    return utli_h(utli_voice_text('scenario.head', $c)) . utli_p(utli_voice_html($key, $c));
}

function utli_write(string $type, array $b, int $idx): array
{
    $odds = $type === 'soi-keo';
    $label = $odds ? 'Soi kèo' : 'Nhận định';
    [$h, $a] = array($b['h']['name'], $b['a']['name']);
    $vs = $h . ' vs ' . $a;
    $priced = isset($b['mw']);
    $line = $priced ? utli_txt_handicap($b) . ', mốc tài xỉu ' . $b['ou'][0] : '';
    $score = $priced ? $h . ' ' . $b['score'] . ' ' . $a : '';
    $c = utli_voice_with(
        array('idx' => $idx, 't' => array(), 'links' => array(
            '{league_link}' => utli_link($b['league_url'], $b['league']),
            '{match_link}' => utli_link($b['url'], $vs),
            '{table_link}' => utli_link($b['table_url'], 'bảng xếp hạng ' . $b['league']),
            '{odds_link}' => utli_link($b['odds_url'], 'tỷ lệ kèo hôm nay'),
            '{score_line}' => '<strong>' . esc_html($score) . '</strong>',
        )),
        array(
            'home' => $h, 'away' => $a, 'vs' => $vs, 'league' => $b['league'], 'stage' => $b['round'] ?: $b['league'], 'label' => $label, 'line' => $line, 'venue' => $b['venue'],
            'hour' => utli_time($b['ts'], 'H') . 'h' . utli_time($b['ts'], 'i'), 'day' => utli_time($b['ts'], 'd/m'), 'date' => utli_time($b['ts'], 'd/m/Y'), 'dmy' => utli_time($b['ts'], 'd-m-Y'),
        )
    );
    $c['t']['{score_line}'] = $score;

    $out = utli_p(utli_voice_html($b['venue'] ? 'intro.top' : 'intro.novenue', $c), utli_voice_html('intro.open', $c))
        . utli_p(
            $priced ? utli_voice_html('snapshot.priced', utli_voice_with($c, array('mw_h' => $b['mw'][0], 'mw_d' => $b['mw'][1], 'mw_a' => $b['mw'][2]))) : utli_voice_html('snapshot.plain', $c),
            utli_voice_compare($b, $c)
        );
    $known = $b['h']['n'] && $b['a']['n'];
    $parts = array(
        'context' => utli_h(utli_voice_text('context.head', $c)) . utli_p(utli_voice_html('context.body', $c), utli_voice_html($b['venue'] ? 'context.venue' : 'context.novenue', $c)),
        'odds' => utli_voice_odds($b, $c),
        'form' => utli_h(utli_voice_text('form.head', $c)) . ($known ? utli_p(utli_voice_html('form.intro', $c)) : '')
            . utli_h(utli_voice_text('form.team', utli_voice_with($c, array('team' => $h)), 'h'), 3) . utli_voice_form($b, $c, 'h')
            . utli_h(utli_voice_text('form.team', utli_voice_with($c, array('team' => $a)), 'a'), 3) . utli_voice_form($b, $c, 'a'),
        'h2h' => utli_h(utli_voice_text('h2h.head', $c)) . utli_voice_h2h($b, $c),
        'table' => utli_voice_table($b, $c),
        'scenario' => utli_voice_scenario($b, $c),
        'squad' => utli_h(utli_voice_text('squad.head', $c)) . utli_p(utli_voice_html('squad.body', $c)),
    );
    $orders = (array) (utli_voice()['order.' . $type] ?? array());
    foreach ($orders ? utli_voice_pick(array_values($orders), 'order.' . $type, $idx) : array_keys($parts) as $key) {
        $out .= $parts[$key] ?? '';
    }

    if ($priced) {
        $said = implode(', ', array_filter(array(utli_txt_lean_ah($b), utli_txt_lean_ou($b))));
        $c = utli_voice_with($c, array('h_goals' => utli_dec($b['goals'][0], 2), 'a_goals' => utli_dec($b['goals'][1], 2), 'said' => $said, 'top3' => implode(', ', array_map(fn ($s, $p) => $s . ' (' . utli_pct($p) . ')', array_keys($b['top']), $b['top']))));
        $out .= utli_h(utli_voice_text('predict.head', $c))
            . utli_p(utli_voice_html('predict.pick', $c), utli_voice_html('predict.model', $c), $said !== '' && $b['score'] !== array_key_first($b['top']) ? utli_voice_html('predict.agree', $c) : '')
            . utli_p(utli_voice_html('predict.caution', $c));
    }

    $out .= utli_h(utli_voice_text('faq.head', $c))
        . utli_h(utli_voice_text('faq.when.q', $c), 3) . utli_p(utli_voice_html($b['venue'] ? 'faq.when.venue' : 'faq.when.a', $c))
        . ($priced
            ? utli_h(utli_voice_text('faq.odds.q', $c), 3) . utli_p(utli_voice_html('faq.odds.a', $c))
                . utli_h(utli_voice_text('faq.score.q', $c), 3) . utli_p(utli_voice_html('faq.score.a', $c))
            : '')
        . utli_h(utli_voice_text('faq.where.q', $c), 3) . utli_p(utli_voice_html('faq.where.a', $c))
        . utli_h(utli_voice_text('close.head', $c)) . utli_p(utli_voice_html('close.body', $c)) . utli_p('<em>' . utli_voice_html('close.responsible', $c) . '</em>');

    $state = $priced ? 'priced' : 'plain';
    return array(
        'title' => utli_voice_text('title.' . $type, $c),
        'slug' => sanitize_title(utli_voice_text('slug.' . $type, $c)),
        'excerpt' => utli_voice_text('lead.' . $type . '.' . $state, $c),
        'tags' => array($b['league']),
        'seo_title' => utli_voice_text('seo.' . $type, $c) . ' | Nhà Cái Uy Tín Lịch',
        'desc' => wp_html_excerpt(utli_voice_text('desc.' . $state, $c), 158, '…'),
        'kw' => ($odds ? 'soi kèo ' : 'nhận định ') . $vs . ', ' . ($odds ? 'kèo ' : 'dự đoán ') . $vs . ', tỷ lệ kèo ' . $vs,
        'content' => trim($out),
        'pick' => $priced ? array('ah' => array($b['ah'][0], $b['lean_ah']), 'ou' => array($b['ou'][0], $b['lean_ou']), 'score' => $b['score'], 'at' => $b['at'], 'ts' => $b['ts']) : '',
    );
}

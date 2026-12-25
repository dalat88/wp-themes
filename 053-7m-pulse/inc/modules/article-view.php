<?php
defined('ABSPATH') || exit;

function svpu_odd($value, $open = null, string $class = ''): string
{
    $v = trim((string) ($value ?? ''));
    $o = trim((string) ($open ?? ''));
    $dir = is_numeric($v) && is_numeric($o) && (float) $v !== (float) $o ? ((float) $v > (float) $o ? 'up' : 'down') : '';
    return '<span class="m7-odd' . ($class !== '' ? ' ' . esc_attr($class) : '') . ($dir ? ' m7-is-' . $dir : '') . '"' . ($dir ? ' title="Mở cửa: ' . esc_attr($o) . '"' : '') . '>'
        . esc_html($v === '' ? '—' : $v) . ($dir ? '<i class="m7-move" aria-hidden="true">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function svpu_article_table(array $head, array $rows): string
{
    if (!$rows) {
        return '';
    }
    return '<div class="m7-tbl-wrap"><table class="m7-xl m7-efacts"><thead><tr>' . implode('', array_map(fn ($c) => '<th>' . esc_html($c) . '</th>', $head)) . '</tr></thead><tbody>'
        . implode('', array_map(fn ($r) => '<tr><th scope="row">' . esc_html((string) array_shift($r)) . '</th>' . implode('', array_map(fn ($c) => '<td>' . (is_array($c) ? svpu_odd($c[0], $c[1]) : esc_html((string) $c)) . '</td>', $r)) . '</tr>', $rows)) . '</tbody></table></div>';
}

function svpu_article_facts_html(array $f): string
{
    [$h, $a] = array($f['home'], $f['away']);
    $rows = array();
    $place = fn ($t) => isset($f['table'][$t['id']]) ? 'Thứ ' . $f['table'][$t['id']]['rk'] . ', ' . $f['table'][$t['id']]['pts'] . ' điểm' : '';
    if ($place($h) !== '' && $place($a) !== '') {
        $rows[] = array('Thứ hạng', $place($h), $place($a));
    }
    $x = svpu_article_record($f['recent']['home'], (int) $h['id'], $f['ts'], 5);
    $y = svpu_article_record($f['recent']['away'], (int) $a['id'], $f['ts'], 5);
    if ($x['n'] && $y['n']) {
        $won = fn ($t) => $t['w'] . ' thắng, ' . $t['d'] . ' hòa, ' . $t['l'] . ' thua';
        $rows[] = array('Trận gần nhất', $won($x), $won($y));
        $rows[] = array('Bàn thắng mỗi trận', svpu_dec($x['gf'] / $x['n']), svpu_dec($y['gf'] / $y['n']));
        $rows[] = array('Bàn thua mỗi trận', svpu_dec($x['ga'] / $x['n']), svpu_dec($y['ga'] / $y['n']));
    }
    if ($ah = svpu_market_line($f['books'], 'ah')) {
        $rows[] = array('Kèo châu Á', svpu_signed((float) $ah[0]), svpu_signed(-(float) $ah[0]));
    }
    if ($mw = svpu_market_1x2($f['books'])) {
        $open = svpu_market_open($f['books'], 'mw');
        $rows[] = array('Giá thắng trận', array($mw[0], $open[0] ?? null), array($mw[2], $open[2] ?? null));
    }
    return svpu_article_table(array('Chỉ số', $h['name'], $a['name']), $rows);
}

function svpu_article_odds_html(array $f): string
{
    $rows = array();
    if ($x = svpu_market_line($f['books'], 'ah')) {
        $open = svpu_market_open($f['books'], 'ah');
        $rows[] = array('Châu Á', svpu_signed((float) $x[0]), array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = svpu_market_line($f['books'], 'ou')) {
        $open = svpu_market_open($f['books'], 'ou');
        $rows[] = array('Tài xỉu', $x[0], array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = svpu_market_1x2($f['books'])) {
        $open = svpu_market_open($f['books'], 'mw');
        $rows[] = array('1X2', '—', array($x[0], $open[0] ?? null), array($x[1], $open[1] ?? null), array($x[2], $open[2] ?? null));
    }
    return svpu_article_table(array('Thị trường', 'Kèo', 'Chủ / Tài', 'Hòa', 'Khách / Xỉu'), $rows);
}

function svpu_article_tip_html(array $f, array $pick): string
{
    $mw = svpu_market_1x2($f['books']);
    $pct = $mw ? array_map('svpu_pct', svpu_fair(array_slice($mw, 0, 3))) : array();
    return svpu_article_table(
        array('Dự đoán', $f['home']['name'], 'Hòa', $f['away']['name']),
        array_values(array_filter(array(
            array('Tỷ số', explode('-', $pick['score'])[0], '—', explode('-', $pick['score'])[1]),
            $pct ? array('Khả năng theo giá 1X2', ...$pct) : null,
        )))
    );
}

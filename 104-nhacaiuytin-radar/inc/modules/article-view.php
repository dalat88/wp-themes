<?php
defined('ABSPATH') || exit;

function utra_odd($value, $open = null, string $class = ''): string
{
    $v = trim((string) ($value ?? ''));
    $o = trim((string) ($open ?? ''));
    $dir = is_numeric($v) && is_numeric($o) && (float) $v !== (float) $o ? ((float) $v > (float) $o ? 'up' : 'down') : '';
    return '<span class="utra-rateone' . ($class !== '' ? ' ' . esc_attr($class) : '') . ($dir ? ' utra-when-' . $dir : '') . '"' . ($dir ? ' title="Mở cửa: ' . esc_attr($o) . '"' : '') . '>'
        . esc_html($v === '' ? '—' : $v) . ($dir ? '<i class="utra-motion" aria-hidden="true">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function utra_article_table(array $head, array $rows): string
{
    if (!$rows) {
        return '';
    }
    return '<div class="utra-table-holder"><table class="utra-huge utra-matchfacts"><thead><tr>' . implode('', array_map(fn ($c) => '<th>' . esc_html($c) . '</th>', $head)) . '</tr></thead><tbody>'
        . implode('', array_map(fn ($r) => '<tr><th scope="row">' . esc_html((string) array_shift($r)) . '</th>' . implode('', array_map(fn ($c) => '<td>' . (is_array($c) ? utra_odd($c[0], $c[1]) : esc_html((string) $c)) . '</td>', $r)) . '</tr>', $rows)) . '</tbody></table></div>';
}

function utra_article_facts_html(array $f): string
{
    [$h, $a] = array($f['home'], $f['away']);
    $rows = array();
    $place = fn ($t) => isset($f['table'][$t['id']]) ? 'Thứ ' . $f['table'][$t['id']]['rk'] . ', ' . $f['table'][$t['id']]['pts'] . ' điểm' : '';
    if ($place($h) !== '' && $place($a) !== '') {
        $rows[] = array('Thứ hạng', $place($h), $place($a));
    }
    $x = utra_article_record($f['recent']['home'], (int) $h['id'], $f['ts'], 5);
    $y = utra_article_record($f['recent']['away'], (int) $a['id'], $f['ts'], 5);
    if ($x['n'] && $y['n']) {
        $won = fn ($t) => $t['w'] . ' thắng, ' . $t['d'] . ' hòa, ' . $t['l'] . ' thua';
        $rows[] = array('Trận gần nhất', $won($x), $won($y));
        $rows[] = array('Bàn thắng mỗi trận', utra_dec($x['gf'] / $x['n']), utra_dec($y['gf'] / $y['n']));
        $rows[] = array('Bàn thua mỗi trận', utra_dec($x['ga'] / $x['n']), utra_dec($y['ga'] / $y['n']));
    }
    if ($ah = utra_market_line($f['books'], 'ah')) {
        $rows[] = array('Kèo châu Á', utra_signed((float) $ah[0]), utra_signed(-(float) $ah[0]));
    }
    if ($mw = utra_market_1x2($f['books'])) {
        $open = utra_market_open($f['books'], 'mw');
        $rows[] = array('Giá thắng trận', array($mw[0], $open[0] ?? null), array($mw[2], $open[2] ?? null));
    }
    return utra_article_table(array('Chỉ số', $h['name'], $a['name']), $rows);
}

function utra_article_odds_html(array $f): string
{
    $rows = array();
    if ($x = utra_market_line($f['books'], 'ah')) {
        $open = utra_market_open($f['books'], 'ah');
        $rows[] = array('Châu Á', utra_signed((float) $x[0]), array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = utra_market_line($f['books'], 'ou')) {
        $open = utra_market_open($f['books'], 'ou');
        $rows[] = array('Tài xỉu', $x[0], array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = utra_market_1x2($f['books'])) {
        $open = utra_market_open($f['books'], 'mw');
        $rows[] = array('1X2', '—', array($x[0], $open[0] ?? null), array($x[1], $open[1] ?? null), array($x[2], $open[2] ?? null));
    }
    return utra_article_table(array('Thị trường', 'Kèo', 'Chủ / Tài', 'Hòa', 'Khách / Xỉu'), $rows);
}

function utra_article_tip_html(array $f, array $pick): string
{
    $mw = utra_market_1x2($f['books']);
    $pct = $mw ? array_map('utra_pct', utra_fair(array_slice($mw, 0, 3))) : array();
    return utra_article_table(
        array('Dự đoán', $f['home']['name'], 'Hòa', $f['away']['name']),
        array_values(array_filter(array(
            array('Tỷ số', explode('-', $pick['score'])[0], '—', explode('-', $pick['score'])[1]),
            $pct ? array('Khả năng theo giá 1X2', ...$pct) : null,
        )))
    );
}

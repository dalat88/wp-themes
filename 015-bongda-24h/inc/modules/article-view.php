<?php
defined('ABSPATH') || exit;

function bdhh_odd($value, $open = null, string $class = ''): string
{
    $v = trim((string) ($value ?? ''));
    $o = trim((string) ($open ?? ''));
    $dir = is_numeric($v) && is_numeric($o) && (float) $v !== (float) $o ? ((float) $v > (float) $o ? 'up' : 'down') : '';
    return '<span class="bdhh-quoteone' . ($class !== '' ? ' ' . esc_attr($class) : '') . ($dir ? ' bdhh-at-' . $dir : '') . '"' . ($dir ? ' title="Mở cửa: ' . esc_attr($o) . '"' : '') . '>'
        . esc_html($v === '' ? '—' : $v) . ($dir ? '<i class="bdhh-shiftto" aria-hidden="true">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function bdhh_article_table(array $head, array $rows): string
{
    if (!$rows) {
        return '';
    }
    return '<div class="bdhh-tableau-shellbox"><table class="bdhh-huge bdhh-matchfacts"><thead><tr>' . implode('', array_map(fn ($c) => '<th>' . esc_html($c) . '</th>', $head)) . '</tr></thead><tbody>'
        . implode('', array_map(fn ($r) => '<tr><th scope="row">' . esc_html((string) array_shift($r)) . '</th>' . implode('', array_map(fn ($c) => '<td>' . (is_array($c) ? bdhh_odd($c[0], $c[1]) : esc_html((string) $c)) . '</td>', $r)) . '</tr>', $rows)) . '</tbody></table></div>';
}

function bdhh_article_facts_html(array $f): string
{
    [$h, $a] = array($f['home'], $f['away']);
    $rows = array();
    $place = fn ($t) => isset($f['table'][$t['id']]) ? 'Thứ ' . $f['table'][$t['id']]['rk'] . ', ' . $f['table'][$t['id']]['pts'] . ' điểm' : '';
    if ($place($h) !== '' && $place($a) !== '') {
        $rows[] = array('Thứ hạng', $place($h), $place($a));
    }
    $x = bdhh_article_record($f['recent']['home'], (int) $h['id'], $f['ts'], 5);
    $y = bdhh_article_record($f['recent']['away'], (int) $a['id'], $f['ts'], 5);
    if ($x['n'] && $y['n']) {
        $won = fn ($t) => $t['w'] . ' thắng, ' . $t['d'] . ' hòa, ' . $t['l'] . ' thua';
        $rows[] = array('Trận gần nhất', $won($x), $won($y));
        $rows[] = array('Bàn thắng mỗi trận', bdhh_dec($x['gf'] / $x['n']), bdhh_dec($y['gf'] / $y['n']));
        $rows[] = array('Bàn thua mỗi trận', bdhh_dec($x['ga'] / $x['n']), bdhh_dec($y['ga'] / $y['n']));
    }
    if ($ah = bdhh_market_line($f['books'], 'ah')) {
        $rows[] = array('Kèo châu Á', bdhh_signed((float) $ah[0]), bdhh_signed(-(float) $ah[0]));
    }
    if ($mw = bdhh_market_1x2($f['books'])) {
        $open = bdhh_market_open($f['books'], 'mw');
        $rows[] = array('Giá thắng trận', array($mw[0], $open[0] ?? null), array($mw[2], $open[2] ?? null));
    }
    return bdhh_article_table(array('Chỉ số', $h['name'], $a['name']), $rows);
}

function bdhh_article_odds_html(array $f): string
{
    $rows = array();
    if ($x = bdhh_market_line($f['books'], 'ah')) {
        $open = bdhh_market_open($f['books'], 'ah');
        $rows[] = array('Châu Á', bdhh_signed((float) $x[0]), array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = bdhh_market_line($f['books'], 'ou')) {
        $open = bdhh_market_open($f['books'], 'ou');
        $rows[] = array('Tài xỉu', $x[0], array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = bdhh_market_1x2($f['books'])) {
        $open = bdhh_market_open($f['books'], 'mw');
        $rows[] = array('1X2', '—', array($x[0], $open[0] ?? null), array($x[1], $open[1] ?? null), array($x[2], $open[2] ?? null));
    }
    return bdhh_article_table(array('Thị trường', 'Kèo', 'Chủ / Tài', 'Hòa', 'Khách / Xỉu'), $rows);
}

function bdhh_article_tip_html(array $f, array $pick): string
{
    $mw = bdhh_market_1x2($f['books']);
    $pct = $mw ? array_map('bdhh_pct', bdhh_fair(array_slice($mw, 0, 3))) : array();
    return bdhh_article_table(
        array('Dự đoán', $f['home']['name'], 'Hòa', $f['away']['name']),
        array_values(array_filter(array(
            array('Tỷ số', explode('-', $pick['score'])[0], '—', explode('-', $pick['score'])[1]),
            $pct ? array('Khả năng theo giá 1X2', ...$pct) : null,
        )))
    );
}

<?php
defined('ABSPATH') || exit;

function kni_odd($value, $open = null, string $class = ''): string
{
    $v = trim((string) ($value ?? ''));
    $o = trim((string) ($open ?? ''));
    $dir = is_numeric($v) && is_numeric($o) && (float) $v !== (float) $o ? ((float) $v > (float) $o ? 'up' : 'down') : '';
    return '<span class="kni-pricecell' . ($class !== '' ? ' ' . esc_attr($class) : '') . ($dir ? ' kni-so-' . $dir : '') . '"' . ($dir ? ' title="Mở cửa: ' . esc_attr($o) . '"' : '') . '>'
        . esc_html($v === '' ? '—' : $v) . ($dir ? '<i class="kni-travel" aria-hidden="true">' . ($dir === 'up' ? '▲' : '▼') . '</i>' : '') . '</span>';
}

function kni_article_table(array $head, array $rows): string
{
    if (!$rows) {
        return '';
    }
    return '<div class="kni-table-envelope"><table class="kni-massive kni-postfacts"><thead><tr>' . implode('', array_map(fn ($c) => '<th>' . esc_html($c) . '</th>', $head)) . '</tr></thead><tbody>'
        . implode('', array_map(fn ($r) => '<tr><th scope="row">' . esc_html((string) array_shift($r)) . '</th>' . implode('', array_map(fn ($c) => '<td>' . (is_array($c) ? kni_odd($c[0], $c[1]) : esc_html((string) $c)) . '</td>', $r)) . '</tr>', $rows)) . '</tbody></table></div>';
}

function kni_article_facts_html(array $f): string
{
    [$h, $a] = array($f['home'], $f['away']);
    $rows = array();
    $place = fn ($t) => isset($f['table'][$t['id']]) ? 'Thứ ' . $f['table'][$t['id']]['rk'] . ', ' . $f['table'][$t['id']]['pts'] . ' điểm' : '';
    if ($place($h) !== '' && $place($a) !== '') {
        $rows[] = array('Thứ hạng', $place($h), $place($a));
    }
    $x = kni_article_record($f['recent']['home'], (int) $h['id'], $f['ts'], 5);
    $y = kni_article_record($f['recent']['away'], (int) $a['id'], $f['ts'], 5);
    if ($x['n'] && $y['n']) {
        $won = fn ($t) => $t['w'] . ' thắng, ' . $t['d'] . ' hòa, ' . $t['l'] . ' thua';
        $rows[] = array('Trận gần nhất', $won($x), $won($y));
        $rows[] = array('Bàn thắng mỗi trận', kni_dec($x['gf'] / $x['n']), kni_dec($y['gf'] / $y['n']));
        $rows[] = array('Bàn thua mỗi trận', kni_dec($x['ga'] / $x['n']), kni_dec($y['ga'] / $y['n']));
    }
    if ($ah = kni_market_line($f['books'], 'ah')) {
        $rows[] = array('Kèo châu Á', kni_signed((float) $ah[0]), kni_signed(-(float) $ah[0]));
    }
    if ($mw = kni_market_1x2($f['books'])) {
        $open = kni_market_open($f['books'], 'mw');
        $rows[] = array('Giá thắng trận', array($mw[0], $open[0] ?? null), array($mw[2], $open[2] ?? null));
    }
    return kni_article_table(array('Chỉ số', $h['name'], $a['name']), $rows);
}

function kni_article_odds_html(array $f): string
{
    $rows = array();
    if ($x = kni_market_line($f['books'], 'ah')) {
        $open = kni_market_open($f['books'], 'ah');
        $rows[] = array('Châu Á', kni_signed((float) $x[0]), array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = kni_market_line($f['books'], 'ou')) {
        $open = kni_market_open($f['books'], 'ou');
        $rows[] = array('Tài xỉu', $x[0], array($x[1], $open[0] ?? null), '—', array($x[2], $open[1] ?? null));
    }
    if ($x = kni_market_1x2($f['books'])) {
        $open = kni_market_open($f['books'], 'mw');
        $rows[] = array('1X2', '—', array($x[0], $open[0] ?? null), array($x[1], $open[1] ?? null), array($x[2], $open[2] ?? null));
    }
    return kni_article_table(array('Thị trường', 'Kèo', 'Chủ / Tài', 'Hòa', 'Khách / Xỉu'), $rows);
}

function kni_article_tip_html(array $f, array $pick): string
{
    $mw = kni_market_1x2($f['books']);
    $pct = $mw ? array_map('kni_pct', kni_fair(array_slice($mw, 0, 3))) : array();
    return kni_article_table(
        array('Dự đoán', $f['home']['name'], 'Hòa', $f['away']['name']),
        array_values(array_filter(array(
            array('Tỷ số', explode('-', $pick['score'])[0], '—', explode('-', $pick['score'])[1]),
            $pct ? array('Khả năng theo giá 1X2', ...$pct) : null,
        )))
    );
}

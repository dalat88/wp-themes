<?php
defined('ABSPATH') || exit;

const S113_SKIES = array(
    'night' => array('Nửa đêm về sáng', 0, 5, 'Trận từ 0 giờ tới trước 5 giờ. Tính ra là thức tiếp sau tối nay.'),
    'dawn' => array('Bình minh', 5, 11, 'Từ 5 giờ tới trước 11 giờ, phần lớn là các giải châu Mỹ.'),
    'day' => array('Ban ngày', 11, 17, 'Từ 11 giờ tới trước 17 giờ, giờ của bóng đá châu Á và Úc.'),
    'dusk' => array('Chiều tối', 17, 24, 'Từ 17 giờ tới hết ngày, đúng lúc tan làm.'),
);

function s113_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s113-tablet-team' . ($t['win'] ? ' s113-tablet-won' : '') . '">' . s113_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $score = s113_event_score($e);
    $ns = $score === '–';
    return s113_event_open($e, 's113-tablet')
        . $side($e['home'])
        . '<span class="s113-tablet-mid"><b>' . esc_html($ns ? s113_time('H:i', $e['ts']) : $score) . '</b><small>' . esc_html(s113_when($e)) . '</small></span>'
        . $side($e['away'])
        . '<span class="s113-tablet-league">' . esc_html($e['league']['name']) . '</span>'
        . s113_event_close($e);
}

function s113_ui_post(array $p): string
{
    return '<article class="s113-letter"><a href="' . esc_url($p['url']) . '"><span class="s113-letter-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s113_time('c', $p['ts'])) . '">' . esc_html(s113_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s113_first_up(array $events): ?array
{
    $open = s113_event_pick($events, 'ns');
    usort($open, fn ($a, $b) => array($a['ts'], -$a['hot']) <=> array($b['ts'], -$b['hot']));
    return $open[0] ?? null;
}

function s113_skies(array $events, int $max): string
{
    $top = array_flip(array_map('strval', S113_SITE['top_leagues']));
    $more = s113_url('tomorrow') ?: s113_url('fixtures', array(s113_day(1)));
    $html = '';
    foreach (S113_SKIES as $key => [$name, $from, $to, $say]) {
        $set = array_values(array_filter($events, fn ($e) => (int) s113_time('G', $e['ts']) >= $from && (int) s113_time('G', $e['ts']) < $to));
        usort($set, fn ($a, $b) => array($a['state'] === 'off' ? 1 : 0, isset($top[(string) $a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array($b['state'] === 'off' ? 1 : 0, isset($top[(string) $b['league']['id']]) ? 0 : 1, -$b['hot']));
        $show = array_slice($set, 0, $max);
        usort($show, fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $body = $show ? '<div class="s113-sky-list">' . implode('', array_map('s113_ui_event', $show)) . '</div>' : '<p class="s113-sky-none">Nguồn không có trận nào trong khoảng này.</p>';
        $rest = count($set) - count($show);
        $html .= '<section class="s113-sky s113-sky-' . $key . '"><div class="s113-sky-in"><header><h2>' . esc_html($name) . '</h2><p class="s113-sky-hours">' . sprintf('%02dh đến %02dh', $from, $to) . '</p><p>' . esc_html($say) . '</p></header><div>' . $body . ($rest > 0 ? '<p class="s113-sky-more"><a href="' . esc_url($more) . '">Thêm ' . $rest . ' trận nữa' . s113_icon('go', 16) . '</a></p>' : '') . '</div></div></section>';
    }
    return $html;
}

function s113_countdown(int $ts, string $label): string
{
    $left = max(0, $ts - time());
    $html = '';
    foreach (array('giờ' => intdiv($left, 3600), 'phút' => intdiv($left % 3600, 60), 'giây' => $left % 60) as $unit => $n) {
        $html .= '<span class="s113-wake-cell"><b data-unit>' . sprintf('%02d', $n) . '</b><small>' . $unit . '</small></span>';
    }
    return '<div class="s113-wake" data-until="' . $ts . '"><p>' . esc_html($label) . '</p><p class="s113-wake-cells" aria-hidden="true">' . $html . '</p></div>';
}

function s113_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s113_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s113_time('Y-m-d', $e['ts']) === s113_day()) {
        return $e['label'];
    }
    return s113_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}

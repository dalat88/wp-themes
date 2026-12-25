<?php
defined('ABSPATH') || exit;

const KF_LED_MAX = 12;

function kf_led_strip(): string
{
    $cell = fn (string $state, string $href, string $label, string $home, string $board, string $away, string $data = '') => sprintf(
        '<a class="kf-led-cell kf-be-%1$s" href="%2$s"%3$s><b class="kf-led-min"%4$s>%5$s</b><span class="kf-led-club">%6$s</span>'
        . '<span class="kf-led-goals"%7$s>%8$s</span><span class="kf-led-club">%9$s</span></a>',
        esc_attr($state),
        esc_url($href),
        $data,
        $data ? ' data-status' : '',
        esc_html($label),
        esc_html($home),
        $data ? ' data-score' : '',
        $board,
        esc_html($away)
    );
    $digits = fn ($h, $a) => '<b>' . (int) $h . '</b><i>-</i><b>' . (int) $a . '</b>';
    $cells = array();
    $live = kf_match_feed('live.json');
    if (!is_wp_error($live)) {
        $rows = array_filter($live['matches'], fn ($m) => in_array(kf_state($m), array('live', 'ht'), true));
        usort($rows, fn ($a, $b) => array(!$a['hot'], $a['ts']) <=> array(!$b['hot'], $b['ts']));
        foreach (array_slice($rows, 0, KF_LED_MAX) as $m) {
            $score = kf_score($m) ?? array(0, 0);
            $state = kf_state($m);
            $cells[] = $cell($state, kf_match_url($m), kf_status_label($m), $m['home']['name'], $digits($score[0], $score[1]), $m['away']['name'], sprintf(' data-mid="%d" data-ts="%d" data-state="%s"', $m['id'], $m['ts'], esc_attr($state)));
        }
    }
    $side = count($cells) < KF_LED_MAX ? kf_sidebar() : array();
    $now = time();
    foreach ($side['upcoming'] ?? array() as $m) {
        if ((int) $m['ts'] >= $now) {
            $cells[] = $cell('ns', kf_url('fixtures'), kf_time((int) $m['ts']), $m['h'], '<i>vs</i>', $m['a']);
        }
    }
    foreach (array_reverse($side['results'] ?? array()) as $m) {
        $cells[] = $cell('done', kf_url('results'), 'KT', $m['h'], $digits($m['gh'], $m['ga']), $m['a']);
    }
    if (!$cells) {
        return '';
    }
    return '<div class="kf-led" role="region" data-live-date="live" aria-label="Bảng điện tỷ số">'
        . '<a class="kf-led-pilltag" href="' . esc_url(kf_url('live')) . '"><i class="kf-bullet" aria-hidden="true"></i>Live</a>'
        . '<div class="kf-led-track">' . implode('', array_slice($cells, 0, KF_LED_MAX)) . '</div></div>';
}

function kf_league_chips(): string
{
    $current = (int) (kf_ctx()['league']['id'] ?? 0);
    $html = '';
    foreach (kf_featured() as $id => $l) {
        $html .= '<a class="kf-cups-chip' . ($current === $id ? ' kf-be-current' : '') . '" href="' . esc_url(kf_league_url($l)) . '"' . ($current === $id ? ' aria-current="page"' : '') . '>'
            . kf_img('leagues', $id, 'Logo ' . $l['name'], 20) . '<span>' . esc_html($l['short']) . '</span></a>';
    }
    return '<nav class="kf-cups" aria-label="Giải đấu hàng đầu"><div class="kf-cups-inbox">' . $html
        . '<a class="kf-cups-all" href="' . esc_url(kf_url('leagues')) . '">Tất cả <span aria-hidden="true">→</span></a></div></nav>';
}

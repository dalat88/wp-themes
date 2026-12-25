<?php
defined('ABSPATH') || exit;

function s234_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s234_od_join($m['event']);
    $facts = s234_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s234-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s234_icon('go', 16) . '</a>' : '';
    return '<article class="s234-brief">' . s234_ui_event($e) . s234_od_sheet($e, $markets) . ($e['chance'] ? s234_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s234-guideline">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s234_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s234_focus(8);
    $rest = s234_od_next(30);
    return array(
        'html' => s234_stamp($list) . ($list['items'] ? '<div class="s234-briefs">' . implode('', array_map(fn ($m) => s234_tip($m), $list['items'])) . '</div>' : s234_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s234_section('Các trận khác có giá', $rest['items'] ? s234_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s234_url('odds'), 'Cả ngày') . s234_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s234_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s234_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s234_od_join($e);
    $sheet = s234_od_sheet($pre);
    return ($run ? s234_section('Giá trong trận', s234_od_live_card($run)) : '')
        . s234_section('Giá trước trận', $sheet === '' ? '' : s234_od_formats() . $sheet . ($pre['priced'] ? '<p class="s234-guideline">Giá đọc lúc ' . s234_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s234_section('Xác suất đổi theo giờ', s234_od_chart($pre))
        . s234_section('Các mốc chấp gần nhất', s234_od_ladder($pre, 'ah')) . s234_section('Các mốc tài xỉu gần nhất', s234_od_ladder($pre, 'ou'))
        . s234_section('Giá theo từng nguồn', s234_od_sources($pre)) . s234_section('Ma trận tỷ số', s234_od_matrix($pre));
}

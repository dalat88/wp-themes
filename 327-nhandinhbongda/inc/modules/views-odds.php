<?php
defined('ABSPATH') || exit;

function s231_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s231_od_join($m['event']);
    $facts = s231_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s231-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s231_icon('go', 16) . '</a>' : '';
    return '<article class="s231-brief">' . s231_ui_event($e) . s231_od_sheet($e, $markets) . ($e['chance'] ? s231_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s231-clue">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s231_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s231_focus(8);
    $rest = s231_od_next(30);
    return array(
        'html' => s231_stamp($list) . ($list['items'] ? '<div class="s231-briefs">' . implode('', array_map(fn ($m) => s231_tip($m), $list['items'])) . '</div>' : s231_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s231_section('Các trận khác có giá', $rest['items'] ? s231_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s231_url('odds'), 'Cả ngày') . s231_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s231_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s231_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s231_od_join($e);
    $sheet = s231_od_sheet($pre);
    return ($run ? s231_section('Giá trong trận', s231_od_live_card($run)) : '')
        . s231_section('Giá trước trận', $sheet === '' ? '' : s231_od_formats() . $sheet . ($pre['priced'] ? '<p class="s231-clue">Giá đọc lúc ' . s231_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s231_section('Xác suất đổi theo giờ', s231_od_chart($pre))
        . s231_section('Các mốc chấp gần nhất', s231_od_ladder($pre, 'ah')) . s231_section('Các mốc tài xỉu gần nhất', s231_od_ladder($pre, 'ou'))
        . s231_section('Giá theo từng nguồn', s231_od_sources($pre)) . s231_section('Ma trận tỷ số', s231_od_matrix($pre));
}

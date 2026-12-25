<?php
defined('ABSPATH') || exit;

function s259_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s259_od_join($m['event']);
    $facts = s259_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s259-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s259_icon('go', 16) . '</a>' : '';
    return '<article class="s259-brief">' . s259_ui_event($e) . s259_od_sheet($e, $markets) . ($e['chance'] ? s259_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s259-helpline">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s259_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s259_focus(8);
    $rest = s259_od_next(30);
    return array(
        'html' => s259_stamp($list) . ($list['items'] ? '<div class="s259-briefs">' . implode('', array_map(fn ($m) => s259_tip($m), $list['items'])) . '</div>' : s259_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s259_section('Các trận khác có giá', $rest['items'] ? s259_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s259_url('odds'), 'Cả ngày') . s259_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s259_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s259_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s259_od_join($e);
    $sheet = s259_od_sheet($pre);
    return ($run ? s259_section('Giá trong trận', s259_od_live_card($run)) : '')
        . s259_section('Giá trước trận', $sheet === '' ? '' : s259_od_formats() . $sheet . ($pre['priced'] ? '<p class="s259-helpline">Giá đọc lúc ' . s259_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s259_section('Xác suất đổi theo giờ', s259_od_chart($pre))
        . s259_section('Các mốc chấp gần nhất', s259_od_ladder($pre, 'ah')) . s259_section('Các mốc tài xỉu gần nhất', s259_od_ladder($pre, 'ou'))
        . s259_section('Giá theo từng nguồn', s259_od_sources($pre)) . s259_section('Ma trận tỷ số', s259_od_matrix($pre));
}

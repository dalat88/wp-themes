<?php
defined('ABSPATH') || exit;

function s240_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s240_od_join($m['event']);
    $facts = s240_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s240-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s240_icon('go', 16) . '</a>' : '';
    return '<article class="s240-brief">' . s240_ui_event($e) . s240_od_sheet($e, $markets) . ($e['chance'] ? s240_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s240-notehint">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s240_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s240_focus(8);
    $rest = s240_od_next(30);
    return array(
        'html' => s240_stamp($list) . ($list['items'] ? '<div class="s240-briefs">' . implode('', array_map(fn ($m) => s240_tip($m), $list['items'])) . '</div>' : s240_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s240_section('Các trận khác có giá', $rest['items'] ? s240_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s240_url('odds'), 'Cả ngày') . s240_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s240_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s240_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s240_od_join($e);
    $sheet = s240_od_sheet($pre);
    return ($run ? s240_section('Giá trong trận', s240_od_live_card($run)) : '')
        . s240_section('Giá trước trận', $sheet === '' ? '' : s240_od_formats() . $sheet . ($pre['priced'] ? '<p class="s240-notehint">Giá đọc lúc ' . s240_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s240_section('Xác suất đổi theo giờ', s240_od_chart($pre))
        . s240_section('Các mốc chấp gần nhất', s240_od_ladder($pre, 'ah')) . s240_section('Các mốc tài xỉu gần nhất', s240_od_ladder($pre, 'ou'))
        . s240_section('Giá theo từng nguồn', s240_od_sources($pre)) . s240_section('Ma trận tỷ số', s240_od_matrix($pre));
}

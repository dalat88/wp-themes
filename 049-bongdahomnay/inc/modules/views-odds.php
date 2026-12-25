<?php
defined('ABSPATH') || exit;

function s209_tip(array $m, array $markets = array('ah', 'ou', 'mw')): string
{
    $e = s209_od_join($m['event']);
    $facts = s209_facts_list($m);
    $link = $e['url'] !== '' ? '<a class="s209-section-link" href="' . esc_url($e['url']) . '">Xem đủ số liệu' . s209_icon('go', 16) . '</a>' : '';
    return '<article class="s209-brief">' . s209_ui_event($e) . s209_od_sheet($e, $markets) . ($e['chance'] ? s209_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])) : '') . ($facts !== '' ? $facts : '<p class="s209-clue">Nguồn chưa có phong độ và lịch sử đối đầu của cặp này.</p>') . $link . '</article>';
}

function s209_view_tips(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $list = s209_focus(8);
    $rest = s209_od_next(30);
    return array(
        'html' => s209_stamp($list) . ($list['items'] ? '<div class="s209-briefs">' . implode('', array_map(fn ($m) => s209_tip($m), $list['items'])) . '</div>' : s209_state($list, 'Chưa có trận lớn nào sắp diễn ra.')) . s209_section('Các trận khác có giá', $rest['items'] ? s209_od_board($rest, array('ah', 'ou', 'mw'), '', 8, false) : '', s209_url('odds'), 'Cả ngày') . s209_od_note(),
        'index' => (bool) $list['items'], 'ttl' => 600,
    );
}

function s209_match_odds(array $e): string
{
    $run = array();
    foreach ($e['state'] === 'live' ? s209_od_live()['items'] : array() as $row) {
        $run = $row['id'] === $e['id'] ? $row : $run;
    }
    $pre = s209_od_join($e);
    $sheet = s209_od_sheet($pre);
    return ($run ? s209_section('Giá trong trận', s209_od_live_card($run)) : '')
        . s209_section('Giá trước trận', $sheet === '' ? '' : s209_od_formats() . $sheet . ($pre['priced'] ? '<p class="s209-clue">Giá đọc lúc ' . s209_time('H:i d/m', $pre['priced']) . '. Mũi tên so với lần đầu trang ghi được.</p>' : ''))
        . s209_section('Xác suất đổi theo giờ', s209_od_chart($pre))
        . s209_section('Các mốc chấp gần nhất', s209_od_ladder($pre, 'ah')) . s209_section('Các mốc tài xỉu gần nhất', s209_od_ladder($pre, 'ou'))
        . s209_section('Giá theo từng nguồn', s209_od_sources($pre)) . s209_section('Ma trận tỷ số', s209_od_matrix($pre));
}

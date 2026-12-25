<?php
defined('ABSPATH') || exit;

const S240_SHAPES = array(
    '4-3-3' => array(array(1, 4, 3, 3), 'Ba tiền đạo trải rộng, hai cánh kéo giãn hàng thủ đối phương. Ba tiền vệ phải chạy nhiều vì hai biên ít lùi về.'),
    '4-2-3-1' => array(array(1, 4, 2, 3, 1), 'Hai tiền vệ trụ che trước hàng thủ, ba tiền vệ tấn công chơi sau một trung phong. Dễ chuyển sang 4-4-2 khi mất bóng.'),
    '4-4-2' => array(array(1, 4, 4, 2), 'Hai hàng bốn người đứng gần nhau, khoảng cách các tuyến ngắn. Điểm yếu là dễ thiếu người ở giữa sân khi gặp sơ đồ ba tiền vệ.'),
    '3-5-2' => array(array(1, 3, 5, 2), 'Ba trung vệ cho phép hai cầu thủ chạy biên dâng cao. Khoảng trống sau lưng họ là nơi đối thủ hay đánh vào.'),
    '3-4-3' => array(array(1, 3, 4, 3), 'Pressing cao với ba người ngay tuyến đầu. Hai tiền vệ giữa phải bao phạm vi rộng.'),
    '5-3-2' => array(array(1, 5, 3, 2), 'Hàng thủ năm người khoá hai biên, phản công bằng hai tiền đạo. Đội chơi sơ đồ này thường nhường bóng.'),
    '4-1-4-1' => array(array(1, 4, 1, 4, 1), 'Một tiền vệ trụ đứng giữa hai tuyến để bọc lót. Trung phong dễ bị cô lập nếu hàng tiền vệ dâng chậm.'),
    '4-5-1' => array(array(1, 4, 5, 1), 'Đông người giữa sân để cắt đường chuyền. Cần tiền vệ biên đủ nhanh để hỗ trợ trung phong khi có bóng.'),
);

function s240_shape(array $lines): string
{
    $dots = '';
    $n = count($lines);
    foreach ($lines as $i => $count) {
        for ($k = 0; $k < $count; $k++) {
            $dots .= '<circle cx="' . round(($k + 1) * 200 / ($count + 1), 1) . '" cy="' . round(270 - $i * 235 / max(1, $n - 1), 1) . '" r="9"/>';
        }
    }
    return '<svg class="s240-shape" viewBox="0 0 200 290" role="img" aria-label="' . esc_attr('Sơ đồ ' . implode('-', array_slice($lines, 1))) . '"><path class="s240-shape-lines" d="M4 4h192v282H4zM4 145h192M60 4v34h80V4M60 286v-34h80v34" fill="none"/><circle class="s240-shape-lines" cx="100" cy="145" r="26" fill="none"/>' . $dots . '</svg>';
}

function s240_shape_use(): array
{
    $count = $wins = array();
    foreach (array(0, -1) as $shift) {
        $items = s240_event_pick(s240_fb_day(s240_day($shift))['items'], 'ft');
        usort($items, fn ($a, $b) => $b['hot'] <=> $a['hot']);
        $items = array_slice($items, 0, 8);
        S240_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $items));
        foreach ($items as $e) {
            $m = s240_fb_match((int) $e['league']['id'], (int) $e['id']);
            S240_Feed::drop('football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json');
            foreach ($m['event'] ? $m['lineups'] : array() as $side => $set) {
                if ($set['shape'] !== '') {
                    $count[$set['shape']] = ($count[$set['shape']] ?? 0) + 1;
                    $wins[$set['shape']] = ($wins[$set['shape']] ?? 0) + ($e[$side]['win'] ? 1 : 0);
                }
            }
        }
    }
    arsort($count);
    return array('count' => $count, 'wins' => $wins);
}

function s240_view_shapes(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $html = '';
    foreach (S240_SHAPES as $name => [$lines, $text]) {
        $html .= '<article class="s240-shape-card" id="' . esc_attr('so-do-' . $name) . '">' . s240_shape($lines) . '<div><h2>' . esc_html((string) $name) . '</h2><p>' . esc_html($text) . '</p></div></article>';
    }
    $use = s240_shape_use();
    $sum = array_sum($use['count']);
    $bars = '';
    foreach (array_slice($use['count'], 0, 8, true) as $shape => $n) {
        $bars .= s240_meter(100 * $n / $sum, (string) $shape, $n . ' đội, thắng ' . $use['wins'][$shape]);
    }
    return array('html' => s240_section('Các đội vừa ra sân với sơ đồ nào', $bars !== '' ? $bars . '<p class="s240-notehint">Đếm từ đội hình của các trận lớn hôm qua và hôm nay.</p>' : '') . '<div class="s240-shape-cards">' . $html . '</div>', 'ttl' => 3600);
}

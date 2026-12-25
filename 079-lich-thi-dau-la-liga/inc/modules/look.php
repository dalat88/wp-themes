<?php
defined('ABSPATH') || exit;

function s117_local_hour(int $ts): string
{
    return (string) wp_date('H:i', $ts, new DateTimeZone('Europe/Madrid'));
}

function s117_sun_up(int $ts): bool
{
    $sky = date_sun_info($ts, 40.42, -3.7);
    return $ts >= $sky['sunrise'] && $ts < $sky['sunset'];
}

function s117_ui_event(array $e): string
{
    $side = fn (array $t, string $at) => '<span class="s117-tile-' . $at . ($t['win'] ? ' s117-tile-won' : '') . '">' . s117_logo($t, 34) . '<span>' . esc_html($t['name']) . '</span></span>';
    $local = s117_local_hour($e['ts']);
    $score = s117_event_score($e);
    $say = s117_when($e);
    return s117_event_open($e, 's117-tile ' . (s117_sun_up($e['ts']) ? 's117-tile-sun' : 's117-tile-lamp'))
        . $side($e['home'], 'home')
        . '<span class="s117-tile-mid"><b>' . esc_html($score === '–' ? s117_time('H:i', $e['ts']) : $score) . '</b><small>' . esc_html($say) . '</small></span>'
        . $side($e['away'], 'away')
        . '<span class="s117-tile-local">' . esc_html($local) . ' ở Tây Ban Nha</span>'
        . s117_event_close($e);
}

function s117_ui_post(array $p): string
{
    $kind = 1 + $p['id'] % 3;
    return '<article class="s117-arch"><a href="' . esc_url($p['url']) . '"><span class="s117-arch-top s117-arch-' . $kind . '" aria-hidden="true"></span><span class="s117-arch-say"><h3>' . esc_html($p['title']) . '</h3><small>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s117_time('c', $p['ts'])) . '">' . esc_html(s117_time('d/m/Y', $p['ts'])) . '</time></small></span></a></article>';
}

function s117_door_url(string $round): string
{
    return s117_view_link(s117_view_key('rounds', array('league' => 140)), s117_slug($round));
}

function s117_doors(array $rounds, string $now): string
{
    $set = array();
    foreach (array_keys($rounds) as $name) {
        $set[(int) preg_replace('/\D+/', '', (string) $name)] = (string) $name;
    }
    ksort($set);
    $html = '';
    foreach ($set as $n => $name) {
        $html .= '<li><a href="' . esc_url(s117_door_url($name)) . '"' . ($name === $now ? ' aria-current="true"' : '') . ' aria-label="' . esc_attr($name) . '">' . ($n ?: esc_html($name)) . '</a></li>';
    }
    return $html === '' ? '' : '<ol class="s117-doors">' . $html . '</ol>';
}

function s117_wall(array $items, string $lead): string
{
    usort($items, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    $deco = array(2 => 2, 7 => 3);
    $html = $lead;
    foreach ($items as $i => $e) {
        $html .= s117_ui_event($e) . (isset($deco[$i]) ? '<span class="s117-deco s117-arch-' . $deco[$i] . '" aria-hidden="true"></span>' : '');
    }
    return '<div class="s117-wall">' . $html . '</div>';
}

function s117_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s117_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s117_time('Y-m-d', $e['ts']) === s117_day()) {
        return $e['label'];
    }
    return s117_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}

add_action('s117_content_imported', static function () {
    $copy = array(
        'lich-mua-la-liga' => 'Vòng khai mạc, quãng nghỉ giữa mùa và những tuần đá bù là các mốc để bạn sắp xếp lịch xem dài ngày. Khi ghi lại một trận còn cách vài tháng, hãy đánh dấu xem mới có ngày dự kiến hay đã có cả giờ bóng lăn. Hai mức xác nhận này khác nhau ngay cả trong cùng một vòng.',
        'gio-da-tay-ban-nha' => 'Từ giờ tại sân đến giờ báo thức ở Việt Nam có hai câu hỏi cần giải quyết. Sân nằm ở đâu và trận diễn ra vào tháng nào? Với một lịch gửi từ Tây Ban Nha, hãy giữ nguyên ngày gốc bên cạnh giờ đã đổi để nhận ra những trận vượt qua nửa đêm ở nơi bạn xem.',
        'derby-tay-ban-nha' => 'Trong một trận derby, tên thành phố đôi khi chưa đủ để bạn nhận ra đội nào đón khách. Hãy tìm tên sân và thứ tự hai đội ở lượt đi rồi đối chiếu với lượt về. Nếu bạn quan tâm tới cuộc đua trong cùng thành phố, khoảng cách điểm trước trận cũng là một chi tiết đáng lưu lại.',
        'cup-va-chau-au' => 'Một đội có thể vừa tiếp khách ở giải quốc nội rồi phải đi xa dự cúp châu Âu. Để tính số ngày nghỉ, hãy đặt hai giờ khai cuộc trên cùng múi giờ. Nếu hai đội liên tiếp gặp nhau, tên giải sẽ giúp bạn biết trận nào tính điểm La Liga và trận nào quyết định suất đi tiếp.',
        'luat-va-thuat-ngu' => 'Khi nghe bình luận viên nhắc tới hiệu số, thành tích đối đầu hay một trận đang chờ quyết định, bạn cần biết thuật ngữ đó áp dụng vào thời điểm nào. Hãy phân biệt cột số liệu đang hiện trên bảng với điều khoản được dùng để phân hạng khi các đội đã đá đủ những lượt cần thiết.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s117_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s117_intro_added', 1);
        }
    }
});

<?php
defined('ABSPATH') || exit;

function s105_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s105-cube-team' . ($t['win'] ? ' s105-cube-won' : '') . '">' . s105_logo($t, 34) . '<span>' . esc_html($t['name']) . '</span></span>';
    $open = $e['home']['score'] === '' || $e['away']['score'] === '';
    return s105_event_open($e, 's105-cube') . $side($e['home'])
        . '<span class="s105-cube-mid"><b>' . esc_html($open ? ($e['state'] === 'off' ? $e['label'] : s105_time('H:i', $e['ts'])) : $e['home']['score'] . ':' . $e['away']['score']) . '</b><small>' . esc_html($open ? ($e['state'] === 'ns' ? s105_time('d/m', $e['ts']) : s105_time('H:i', $e['ts'])) : $e['label']) . '</small></span>'
        . $side($e['away']) . s105_event_close($e);
}

function s105_ui_post(array $p): string
{
    return '<article class="s105-leaf"><a href="' . esc_url($p['url']) . '"><span class="s105-leaf-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><span class="s105-leaf-foot"><time datetime="' . esc_attr(s105_time('c', $p['ts'])) . '">' . esc_html(s105_time('d/m/Y', $p['ts'])) . '</time><i>' . s105_icon('out', 20) . '</i></span></a></article>';
}

function s105_tile(string $title, string $body, string $class = '', string $url = '', string $label = ''): string
{
    return '<section class="s105-tile' . ($class !== '' ? ' ' . esc_attr($class) : '') . '"><header class="s105-tile-head"><h2>' . $title . '</h2>' . ($url !== '' ? '<a href="' . esc_url($url) . '" aria-label="' . esc_attr($label) . '">' . s105_icon('out', 20) . '</a>' : '') . '</header>' . $body . '</section>';
}

function s105_league_tiles(array $events, int $max): array
{
    $tiles = array();
    foreach (array_slice(s105_event_groups($events), 0, $max) as $i => $g) {
        $l = $g['league'];
        $all = count($g['items']);
        usort($g['items'], fn ($a, $b) => array_search($a['state'], array('live', 'ns', 'ft', 'unk', 'off'), true) <=> array_search($b['state'], array('live', 'ns', 'ft', 'unk', 'off'), true) ?: $a['ts'] <=> $b['ts']);
        $show = $all > 2 ? 4 : 2;
        $tall = $all > 2;
        $body = '<div class="s105-cubes">' . implode('', array_map('s105_ui_event', array_slice($g['items'], 0, $all > 4 ? 3 : $show))) . '</div>' . ($all > 4 ? '<a class="s105-tile-rest" href="' . esc_url($l['url'] ?: s105_url('fixtures')) . '">Còn ' . ($all - 3) . ' trận của giải</a>' : '');
        $tiles[] = array($tall ? 2 : 1, s105_tile(s105_league_mark($l) . '<span>' . esc_html($l['name']) . '</span>', $body, 's105-tone-' . ($i % 6 + 1) . ($tall ? ' s105-tile-tall' : '') . ($all === 1 ? ' s105-tile-solo' : ''), $l['url'], 'Mở ' . $l['name']));
    }
    return $tiles;
}

function s105_rank_tile(array $table): string
{
    if (!$table['items']) {
        return s105_state($table, 'Bảng chưa có số liệu.');
    }
    $html = '';
    foreach (array_slice($table['items'][0]['rows'], 0, 9) as $r) {
        $html .= '<li><i>' . (int) $r['rk'] . '</i>' . s105_who($r['team'], 22) . '<b>' . (int) $r['pts'] . '</b></li>';
    }
    return '<ol class="s105-stages">' . $html . '</ol>';
}

function s105_bento(array $day, array $live, array $hot): string
{
    $tiles = s105_league_tiles(array_values(array_filter($day['items'], fn ($e) => $e['state'] !== 'live')), 9);
    $tip = s105_fb_chances(s105_day())['items'][0] ?? null;
    $now = $live['items'];
    usort($now, fn ($a, $b) => $b['hot'] <=> $a['hot']);
    $next = array_slice(s105_event_pick($hot['items'], 'ns'), 0, 4);
    $first = $now
        ? s105_tile('Đang đá <em>' . count($now) . '</em>', '<div class="s105-cubes">' . implode('', array_map('s105_ui_event', array_slice($now, 0, 4))) . '</div>' . (count($now) > 4 ? '<a class="s105-tile-rest" href="' . esc_url(s105_url('live')) . '">Còn ' . (count($now) - 4) . ' trận đang đá</a>' : ''), 's105-tile-live s105-tile-big', s105_url('live'), 'Mở mọi trận đang đá')
        : s105_tile('Sắp bóng lăn', $next ? '<div class="s105-cubes">' . implode('', array_map('s105_ui_event', $next)) . '</div>' : s105_none($hot, 'Chưa có trận nào trong vài ngày tới.'), 's105-tile-live s105-tile-big', s105_url('fixtures'), 'Mở lịch');
    $html = $first;
    $cells = 8;
    $table = s105_fb_table(S105_SITE['top_leagues'][0]);
    $rank = s105_tile('<span>' . esc_html($table['league']['name']) . '</span>', s105_rank_tile($table), 's105-tile-rank s105-tile-tall', s105_url('standings'), 'Mở bảng xếp hạng');
    foreach ($tiles as $i => [$size, $tile]) {
        if ($i === 1) {
            $html .= $rank;
            $cells += 2;
        }
        if ($i === 3 && $tip) {
            $html .= s105_tile('Trước trận, nguồn nghiêng về đâu', s105_ui_event($tip) . s105_chance($tip['chance'], array($tip['home']['name'], 'Hoà', $tip['away']['name'])), 's105-tile-tip s105-tile-wide', s105_url('predict'), 'Mở xác suất các trận');
            $cells += 2;
        }
        $html .= $tile;
        $cells += $size;
    }
    $left = (4 - $cells % 4) % 4;
    $more = $left === 0 ? '' : '<a class="s105-tile s105-tile-go' . ($left === 2 ? ' s105-tile-wide' : ($left === 3 ? ' s105-tile-three' : ($left === 0 ? ' s105-tile-four' : ''))) . '" href="' . esc_url(s105_url('fixtures')) . '"><b>' . count($day['items']) . '</b><span>trận trong ngày, xem đủ các ô giải</span>' . s105_icon('go', 28) . '</a>';
    return $html . $more;
}

function s105_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s105-cap"><div class="s105-cap-name">' . s105_crumbs() . '<h1>' . esc_html($title) . '</h1></div>' . ($lead !== '' ? '<p class="s105-cap-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

add_action('s105_content_imported', static function () {
    $copy = array(
        'bat-dau-ngay-bong-da' => 'Bạn thường xem bóng sau bữa tối hay tranh thủ trước giờ đi làm? Với các trận qua nửa đêm, hai khoảng thời gian ấy đôi khi thuộc cùng một lượt đấu. Hãy chọn ngày theo giờ khai cuộc rồi ghi lại các cặp bạn muốn theo dõi. Sáng hôm sau, ngày đã lưu sẽ giúp bạn mở lại đúng lịch.',
        'bo-loc-va-tab' => 'Tên đội còn nằm trong ô tìm kiếm có thể khiến danh sách ngắn hơn bạn nghĩ. Khi chuyển từ trận này sang trận khác, hãy xem lại ngày đang chọn, xóa phần tên cũ rồi thử thẻ Tất cả. Nếu cần so hai sân cùng lúc, bạn có thể mở mỗi đường dẫn trận trong một thẻ trình duyệt riêng.',
        'tran-dang-da' => 'Tỷ số có thể đứng yên trong khi trạng thái trận thay đổi từ nghỉ giữa hiệp sang phút đầu của hiệp hai. Khi hai bảng cho cảm giác lệch nhau, hãy nhìn đồng hồ cập nhật và dòng trạng thái trước. Nếu cùng một phút có nhiều sự kiện, bạn còn cần tên đội để xác định tình huống thuộc bên nào.',
        'sau-khi-het-tran' => 'Khi trận vừa rời danh sách trực tuyến, bạn có thể tìm lại nó theo ngày khai cuộc ở mục Kết quả của ngày đó. Nếu đang ghi điểm cho đội mình thích, nhớ kiểm tra số trận trên bảng xếp hạng trước khi cộng. Đôi khi bảng đã nhận kết quả trong lúc bạn chuyển từ sân này sang sân khác.',
        'hoi-dap-nguoi-moi' => 'Một dấu gạch ở vị trí tỷ số khác gì hai số 0? Tại sao trận đang nghỉ vẫn nằm trong nhóm đang đấu? Với những thắc mắc khi lần đầu xem bảng trực tuyến, hãy ghi lại cả ký hiệu và tên cột nơi bạn thấy nó. Cùng một con số có thể chỉ phút thi đấu, số bàn hoặc số trận.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s105_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s105_intro_added', 1);
        }
    }
});

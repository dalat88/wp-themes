<?php
defined('ABSPATH') || exit;

function s136_ui_event(array $e): string
{
    $open = s136_event_score($e, '') === '';
    $day = s136_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    $side = fn (array $t) => '<span class="s136-memo-team' . ($t['win'] ? ' s136-memo-won' : '') . '">' . s136_logo($t, 22) . '<span class="s136-memo-name">' . esc_html($t['name']) . '</span>' . ($open ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    return s136_event_open($e, 's136-memo')
        . '<span class="s136-memo-when"><b>' . esc_html(s136_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' ? $day : ($e['state'] === 'ft' ? 'Xong ' . $day : $e['label'])) . '</small></span>'
        . $side($e['home']) . $side($e['away'])
        . s136_event_close($e);
}

function s136_ui_post(array $p): string
{
    return '<article class="s136-slip"><a href="' . esc_url($p['url']) . '"><span class="s136-slip-cat">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['lead']) . '</p><time datetime="' . esc_attr(s136_time('c', $p['ts'])) . '">' . esc_html(s136_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s136_stroke(array $percent, array $names): string
{
    $html = '';
    foreach (array_values($percent) as $i => $p) {
        $w = max(4, round($p * 2));
        $html .= '<li><svg viewBox="0 0 200 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0 6 L' . $w . ' 2 L' . max(2, $w - 4) . ' 27 L2 29 Z"/></svg><span>' . esc_html($names[$i]) . '</span><b>' . round($p) . '%</b></li>';
    }
    return '<ul class="s136-strokes">' . $html . '</ul>';
}

function s136_chance(array $percent, array $names): string
{
    return s136_stroke($percent, $names);
}

function s136_chance_card(array $c): string
{
    $score = (string) array_key_first($c['scores']);
    $name = esc_html($c['home']['name']) . ' gặp ' . esc_html($c['away']['name']);
    return '<article class="s136-jot"' . s136_event_attrs($c) . '><p class="s136-jot-when"><b>' . esc_html(s136_time('H:i', $c['ts'])) . '</b> ' . esc_html($c['league']['name']) . '</p><h3>' . ($c['url'] !== '' ? '<a href="' . esc_url($c['url']) . '">' . $name . '</a>' : $name) . '</h3>' . s136_stroke($c['chance'], array('Chủ nhà', 'Hoà', 'Khách')) . ($score !== '' ? '<p class="s136-jot-foot">Tỷ số dễ gặp nhất: ' . esc_html($score) . ', chừng ' . s136_number($c['scores'][$score], 0) . '%</p>' : '') . '</article>';
}

function s136_today(int $max): array
{
    $list = s136_fb_chances(s136_day());
    $items = $list['items'];
    if (count($items) < 4) {
        $items = array_merge($items, s136_fb_chances(s136_day(1))['items']);
    }
    $top = array_flip(S136_SITE['top_leagues']);
    usort($items, fn ($a, $b) => array(isset($top[$a['league']['id']]) ? 0 : 1, -$a['hot']) <=> array(isset($top[$b['league']['id']]) ? 0 : 1, -$b['hot']));
    return array('items' => array_slice($items, 0, $max)) + $list;
}

function s136_tally(array $form): string
{
    $n = array_count_values(array_column(array_slice($form, 0, 5), 'res'));
    return 'thắng ' . ($n['W'] ?? 0) . ', hoà ' . ($n['D'] ?? 0) . ', thua ' . ($n['L'] ?? 0);
}

function s136_jottings(array $m): array
{
    $e = $m['event'];
    $n = s136_h2h_count($m);
    $rows = array();
    foreach (array('home', 'away') as $side) {
        if ($m['form'][$side]) {
            $rows[] = array($e[$side]['name'], count(array_slice($m['form'][$side], 0, 5)) . ' trận gần nhất: ' . s136_tally($m['form'][$side]) . '.');
        }
    }
    $rows[] = array('Đối đầu', $n['all'] ? 'Gặp nhau ' . $n['all'] . ' lần, ' . $e['home']['name'] . ' thắng ' . $n['home'] . ', hoà ' . $n['draw'] . '.' : 'Chưa có trận nào giữa hai đội trong dữ liệu.');
    $rows[] = array('Đội hình', isset($m['lineups']['home'], $m['lineups']['away']) ? 'Đã công bố: ' . $m['lineups']['home']['shape'] . ' gặp ' . $m['lineups']['away']['shape'] . '.' : 'Chưa có. Thường ra trước trận khoảng một giờ.');
    if ($m['referee'] !== '') {
        $rows[] = array('Trọng tài', $m['referee'] . '.');
    }
    return $rows;
}

add_action('s136_content_imported', static function () {
    $copy = array(
        'truoc-gio-bong-lan' => 'Nếu chỉ còn mười phút trước giờ bóng lăn, bạn muốn kiểm tra điều gì trước tiên? Với một đội vừa đổi huấn luyện viên, danh sách đá chính có thể đáng xem hơn chuỗi thắng cũ. Góc chuẩn bị trước trận dành cho những câu hỏi có thể trả lời bằng lịch, nhân sự và bối cảnh của cuộc gặp hôm nay.',
        'thay-doi-trong-ngay' => 'Một cơn mưa làm trận đấu lùi giờ và một cầu thủ rút khỏi danh sách khởi động là hai thay đổi cần kiểm tra ở hai nơi khác nhau. Hãy tìm giờ đá mới trong thông báo của ban tổ chức và đối chiếu nhân sự với cập nhật từ đội bóng. Khi đọc tin trong ngày, nhớ xem giờ đăng trước khi chia sẻ.',
        'bang-keo-trong-ngay' => 'Mỗi lần ghi lại một mức giá, hãy chừa thêm chỗ cho giờ xem và tên cửa tương ứng. Chỉ vài giờ sau bạn có thể quên con số ấy dành cho chủ nhà hay đội khách. Mục đọc bảng kèo tập trung vào cách hiểu điều kiện đi kèm từng dòng giá và giới hạn khi chuyển chúng thành phần trăm.',
        'danh-gia-nhanh' => 'Để đánh giá nhanh một cặp đấu, thử chọn chi tiết có sức bác bỏ ấn tượng đầu tiên của bạn. Đội vừa thắng đậm có chơi hơn người phần lớn thời gian hay không? Câu trả lời có thể khiến bạn xem lại sức tấn công của họ trước một đối thủ còn đủ người và được nghỉ nhiều ngày hơn.',
        'tinh-tao' => 'Sau khi đoán đúng vài trận, người xem dễ nhớ kỹ những lần mình đọc trúng thế trận mà quên các lần đánh giá sai. Thử giữ cả hai nhóm ghi chú rồi đọc lại sau một vòng đấu. Nếu việc theo dõi tỷ lệ khiến bạn căng thẳng hoặc muốn bỏ tiền để gỡ, hãy dừng xem bảng giá và tìm người tin cậy để chia sẻ.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s136_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s136_intro_added', 1);
        }
    }
});

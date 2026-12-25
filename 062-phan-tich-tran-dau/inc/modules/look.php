<?php
defined('ABSPATH') || exit;

function s134_ui_event(array $e): string
{
    $goal = fn (array $t) => '<b>' . esc_html($t['score'] === '' ? '' : (string) $t['score']) . '</b>';
    $side = fn (array $t) => '<span class="s134-sweep-team' . ($t['win'] ? ' s134-sweep-won' : '') . '">' . s134_logo($t, 24) . '<span>' . esc_html($t['name']) . '</span>' . $goal($t) . '</span>';
    $day = s134_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    return s134_event_open($e, 's134-sweep')
        . '<span class="s134-sweep-tag"><b>' . esc_html($e['state'] === 'live' ? $e['label'] : ($e['state'] === 'ft' ? $day : s134_time('H:i', $e['ts']))) . '</b><small>' . esc_html(in_array($e['state'], array('ns', 'live'), true) ? $day : $e['label']) . '</small></span>'
        . '<span class="s134-sweep-glass">' . $side($e['home']) . $side($e['away']) . '</span>'
        . s134_event_close($e);
}

function s134_ui_post(array $p): string
{
    return '<article class="s134-file"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s134_time('c', $p['ts'])) . '">' . esc_html(s134_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s134_match_parts(array $m): array
{
    $raw = $m['odds'] ? array_map(fn ($o) => 1 / $o, $m['odds']) : $m['percent'];
    $sum = array_sum($raw);
    if ($sum <= 0) {
        return array();
    }
    $home = (int) round(100 * $raw[0] / $sum);
    $away = (int) round(100 * $raw[2] / $sum);
    return array($home, 100 - $home - $away, $away);
}

function s134_standing(int $league): array
{
    $out = array();
    foreach (s134_fb_table($league)['items'] as $group) {
        foreach ($group['rows'] as $r) {
            $out[(int) $r['team']['id']] = $r;
        }
    }
    return $out;
}

function s134_pick_subject(array $matches): array
{
    $best = null;
    $low = 999;
    foreach ($matches as $m) {
        $rows = s134_standing((int) $m['event']['league']['id']);
        $sum = (int) ($rows[$m['event']['home']['id']]['rk'] ?? 90) + (int) ($rows[$m['event']['away']['id']]['rk'] ?? 90);
        if ($best === null || $sum < $low) {
            $best = $m;
            $low = $sum;
        }
    }
    return array($best, $low < 90);
}

function s134_orbit(array $m, string $side): string
{
    $team = $m['event'][$side];
    $row = s134_standing((int) $m['event']['league']['id'])[$team['id']] ?? null;
    $marks = array_column(array_slice($m['form'][$side], 0, 5), 'res');
    $games = max(1, (int) ($row['pl'] ?? 1));
    $cell = fn (string $name, string $value, string $more) => '<li><span>' . $name . '</span>' . $value . ($more !== '' ? '<small>' . $more . '</small>' : '') . '</li>';
    return '<ul class="s134-orbit s134-orbit-' . $side . '" aria-label="' . esc_attr('Số liệu của ' . $team['name']) . '">'
        . '<li class="s134-orbit-name">' . esc_html($team['name']) . '</li>'
        . $cell('Thứ hạng', '<b>' . ($row ? (int) $row['rk'] : '–') . '</b>', $row ? (int) $row['pts'] . ' điểm sau ' . (int) $row['pl'] . ' trận' : 'Chưa có bảng điểm')
        . $cell('Năm trận gần nhất', $marks ? s134_form_marks($marks) : '<b>–</b>', $marks ? 'mới nhất ở bên trái' : 'Nguồn chưa ghi nhận')
        . $cell('Ghi và thủng mỗi trận', '<b>' . ($row ? s134_number((int) $row['gf'] / $games, 1) . '<i>/</i>' . s134_number((int) $row['ga'] / $games, 1) : '–') . '</b>', $row ? (int) $row['gf'] . ' bàn ghi, ' . (int) $row['ga'] . ' bàn thủng' : '')
        . '</ul>';
}

function s134_rings(): string
{
    $ticks = '';
    for ($i = 0; $i < 120; $i++) {
        $turn = 2 * M_PI * $i / 120;
        $from = 292;
        $to = $i % 10 === 0 ? 316 : 304;
        $ticks .= 'M' . round(600 + $from * cos($turn), 1) . ' ' . round(400 + $from * sin($turn), 1) . 'L' . round(600 + $to * cos($turn), 1) . ' ' . round(400 + $to * sin($turn), 1);
    }
    return '<svg class="s134-rings" viewBox="0 0 1200 800" aria-hidden="true"><path class="s134-rings-tick" d="' . $ticks . '"/><circle cx="600" cy="400" r="372"/><circle cx="600" cy="400" r="470"/><circle cx="600" cy="400" r="580"/><path class="s134-rings-arm" d="M330 270H150M290 400H150M330 530H150M870 270h180M910 400h140M870 530h180"/><path class="s134-rings-hold" d="M806 606l150 150"/></svg>';
}

function s134_chance(array $percent, array $names): string
{
    $html = '';
    foreach (array('home', 'draw', 'away') as $i => $side) {
        $html .= '<li class="s134-gauge-' . $side . '"><span>' . esc_html($names[$i]) . '</span><meter min="0" max="100" value="' . round($percent[$i]) . '"></meter><b>' . round($percent[$i]) . '%</b></li>';
    }
    return '<ul class="s134-gauge">' . $html . '</ul>';
}

add_action('s134_content_imported', static function () {
    $copy = array(
        'truoc-tran' => 'Trước khi có đội hình, thử ghi lại một câu hỏi có thể kiểm tra khi hai đội ra sân. Chẳng hạn, đội khách còn giữ cặp trung vệ từng chơi ở lần gặp trước hay không? Hãy tìm danh sách của trận cũ trước, giữ tên hai người rồi đối chiếu khi danh sách mới được công bố để tránh nhầm số áo.',
        'trong-tran' => 'Một đội rút tiền đạo khi đang dẫn bàn có thể muốn giữ lợi thế, nhưng cũng có thể cầu thủ vừa gặp vấn đề. Để theo dõi thay đổi trên sân, hãy đánh dấu tỷ số, người vào thay và vị trí thực tế của anh sau vài pha bóng. Giữ câu hỏi về lý do thay người cho đến khi có thông tin xác nhận.',
        'sau-tran' => 'Đọc lại ghi chú trước trận khi bạn đã biết tỷ số cuối là việc dễ bị kết quả chi phối. Hãy thử che tên đội thắng và xem từng tình huống bạn từng dự kiến có thực sự xảy ra hay không. Một nhận xét về cách tạo cơ hội vẫn cần được kiểm tra ngay cả khi bạn đã đoán đúng bên thắng.',
        'keo-cua-tran' => 'Nếu đang lưu các tỷ lệ trước trận để đối chiếu về sau, hãy giữ tên nguồn và giờ lấy số bên cạnh cặp đấu. Khi gặp một mốc đã thay đổi, ghi thêm điều kiện áp dụng ở từng lần xem. Chỉ một ảnh chụp lúc hết trận sẽ khó giúp bạn tìm lại con số người viết từng thấy trước giờ bóng lăn.',
        'loai-tran' => 'Một trận lượt về có thể kết thúc hòa mà vẫn đưa một đội đi tiếp nhờ lợi thế từ lượt đầu. Khi chọn tư liệu để so với trận sắp tới, hãy phân biệt trận vòng bảng, trận loại trực tiếp một lượt và cặp đấu hai lượt. Mỗi cách tổ chức đặt ra một câu hỏi khác về kết quả hai bên cần đạt.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s134_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s134_intro_added', 1);
        }
    }
});

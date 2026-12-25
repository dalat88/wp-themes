<?php
defined('ABSPATH') || exit;

function s186_note_vi(array $e): string
{
    return trim(strtr($e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? ''), array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Group Stage' => 'Vòng bảng', 'Swiss Stage' => 'Vòng Thuỵ Sĩ', 'Regular Season' => 'Vòng chính', 'Group ' => 'Bảng ', 'Playoffs' => 'Playoff')));
}

function s186_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s186-part-name' . ($t['win'] ? ' s186-part-won' : '') . '">' . esc_html(trim($t['name'])) . '</span><b class="s186-part-maps' . ($t['win'] ? ' s186-part-won' : '') . '">' . esc_html((string) $t['score'] === '' ? '–' : (string) $t['score']) . '</b>';
    return s186_event_open($e, 's186-part-row')
        . '<time datetime="' . esc_attr(s186_time('c', $e['ts'])) . '">' . esc_html(s186_time('H:i', $e['ts'])) . '</time>'
        . $side($e['home']) . $side($e['away'])
        . '<span class="s186-part-type">' . esc_html($e['format'] ?? '') . '</span>'
        . '<span class="s186-part-note">' . esc_html($e['state'] === 'live' || $e['state'] === 'off' || $e['state'] === 'unk' ? $e['label'] : s186_note_vi($e)) . '<span class="s186-part-cup"> ' . esc_html($e['league']['name']) . '</span></span>'
        . s186_event_close($e);
}

function s186_ui_post(array $p): string
{
    return '<article class="s186-callout"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ', <time datetime="' . esc_attr(s186_time('c', $p['ts'])) . '">' . esc_html(s186_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s186_rulers(): string
{
    return '<div class="s186-ruler-top" aria-hidden="true"><i>A</i><i>B</i><i>C</i><i>D</i><i>E</i><i>F</i><i>G</i><i>H</i></div><div class="s186-ruler-left" aria-hidden="true"><i>1</i><i>2</i><i>3</i><i>4</i><i>5</i><i>6</i><i>7</i><i>8</i></div>';
}

function s186_page_head(string $title, string $lead = '', string $side = ''): string
{
    return s186_rulers() . '<header class="s186-sheetpage-head">' . s186_crumbs() . '<h1 class="s186-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s186-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s186_fuse(?array $e): string
{
    if (!$e) {
        return '<div class="s186-fuse s186-fuse-off"><p>Chưa có trận nào được hẹn giờ trong tuần tới.</p></div>';
    }
    $left = max(0, $e['ts'] - time());
    $cell = fn (int $n, string $unit) => '<span><b data-unit>' . sprintf('%02d', $n) . '</b><small>' . $unit . '</small></span>';
    return '<div class="s186-fuse" data-until="' . (int) $e['ts'] . '"><p>Trận kế tiếp vào sau</p><div class="s186-fuse-time" aria-hidden="true">' . $cell(intdiv($left, 3600), 'giờ') . $cell(intdiv($left % 3600, 60), 'phút') . $cell($left % 60, 'giây') . '</div>' . s186_event_open($e, 's186-fuse-match') . '<b>' . esc_html(trim($e['home']['name'])) . '</b> gặp <b>' . esc_html(trim($e['away']['name'])) . '</b><small>' . esc_html(s186_time('H:i d/m', $e['ts']) . ', ' . $e['league']['name']) . '</small>' . s186_event_close($e) . '</div>';
}

function s186_rooms(array $events, int $max): string
{
    $groups = s186_event_groups($events);
    usort($groups, fn ($a, $b) => array($b['hot'], count($b['items'])) <=> array($a['hot'], count($a['items'])));
    $html = '';
    foreach (array_slice($groups, 0, $max) as $i => $g) {
        $order = array('live' => 0, 'ns' => 1, 'ft' => 2, 'unk' => 3, 'off' => 4);
        usort($g['items'], fn ($a, $b) => array($order[$a['state']], $a['state'] === 'ft' ? -$a['ts'] : $a['ts']) <=> array($order[$b['state']], $b['state'] === 'ft' ? -$b['ts'] : $b['ts']));
        $from = s186_time('H:i', min(array_column($g['items'], 'ts')));
        $to = s186_time('H:i', max(array_column($g['items'], 'ts')));
        $rows = '';
        foreach (array_slice($g['items'], 0, $i === 0 ? 8 : 4) as $e) {
            $rows .= '<li>' . s186_event_open($e, 's186-spawn') . '<time>' . esc_html($e['state'] === 'live' ? 'đang đấu' : s186_time('H:i', $e['ts'])) . '</time><span' . ($e['home']['win'] ? ' class="s186-part-won"' : '') . '>' . esc_html(trim($e['home']['name'])) . '</span><b>' . esc_html($e['state'] === 'ns' ? 'vs' : s186_event_score($e, ':')) . '</b><span' . ($e['away']['win'] ? ' class="s186-part-won"' : '') . '>' . esc_html(trim($e['away']['name'])) . '</span>' . s186_event_close($e) . '</li>';
        }
        $html .= '<section class="s186-room s186-room-' . ($i + 1) . '"><header><i aria-hidden="true">' . chr(65 + $i) . '</i><h3>' . esc_html($g['league']['name']) . '</h3><p>' . count($g['items']) . ' trận, ' . esc_html($from === $to ? $from : $from . ' đến ' . $to) . '</p></header><ul>' . $rows . '</ul></section>';
    }
    return $html;
}

function s186_profile(array $events): string
{
    $hours = array_fill(0, 24, 0);
    foreach ($events as $e) {
        $hours[(int) s186_time('G', $e['ts'])]++;
    }
    $top = max(1, max($hours));
    $path = 'M0 150';
    $marks = '';
    foreach ($hours as $h => $n) {
        $y = 150 - round(120 * $n / $top);
        $path .= ' L' . ($h * 40) . ' ' . $y . ' L' . ($h * 40 + 40) . ' ' . $y;
        $marks .= $n ? '<text x="' . ($h * 40 + 20) . '" y="' . ($y - 7) . '">' . $n . '</text>' : '';
    }
    $now = round(((int) s186_time('G') * 60 + (int) s186_time('i')) / 1440 * 960);
    $ticks = '';
    foreach (range(0, 21, 3) as $h) {
        $ticks .= '<span>' . sprintf('%02d', $h) . ':00</span>';
    }
    return '<div class="s186-profile" data-scroll><svg viewBox="0 0 960 160" role="img" aria-label="Số trận CS2 bắt đầu theo từng giờ trong ngày"><defs><pattern id="s186-hatch" width="9" height="9" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><path d="M0 0V9"/></pattern></defs><path class="s186-profile-cut" d="' . $path . ' L960 150z"/><path class="s186-profile-base" d="M0 150H960"/><path class="s186-profile-now" aria-current="time" d="M' . $now . ' 4V158"/>' . $marks . '</svg><p aria-hidden="true">' . $ticks . '</p></div>';
}

function s186_canister(): string
{
    return '<svg class="s186-canister" viewBox="0 0 260 460" aria-hidden="true"><path d="M70 130q0-22 22-22h76q22 0 22 22v250q0 22-22 22H92q-22 0-22-22z"/><path d="M70 170h120M70 342h120M102 108V80h56v28M112 80V58h36v22"/><path d="M148 66c46-6 62 22 54 64l-6 40"/><circle cx="92" cy="58" r="17"/><path d="M109 62h6"/><path class="s186-canister-thin" d="M130 30v400M84 188h92M84 206h92M84 224h92M84 288h92M84 306h92M84 324h92"/><path class="s186-canister-hot" d="M70 236h120v34H70z"/><path class="s186-canister-thin" d="M40 108v294M32 108h16M32 402h16M70 424v18M190 424v18M70 434h120"/><g class="s186-canister-dots"><circle cx="92" cy="30" r="5"/><circle cx="130" cy="94" r="5"/><circle cx="70" cy="200" r="5"/><circle cx="70" cy="360" r="5"/><circle cx="202" cy="120" r="5"/><circle cx="190" cy="253" r="5"/><circle cx="190" cy="310" r="5"/><circle cx="190" cy="384" r="5"/></g></svg>';
}

add_action('s186_content_imported', static function () {
    $copy = array(
        'luat-cs2' => 'Bạn nghe bình luận viên nói đội còn một cơ hội ở nhánh dưới nhưng màn hình vừa hiện chữ thua. Hãy xem trận đó thuộc nhánh nào và giải đang áp dụng thể thức gì. Mục Luật và thể thức dành cho các câu hỏi từ phạm vi một vòng chơi đến điều kiện để đội đi tiếp sau một loạt đấu.',
        'kinh-te-cs2' => 'Một người còn giữ được súng sau vòng thua trong khi đồng đội phải mua lại từ đầu. Nếu bạn chỉ nhìn tiền của người ấy, quyết định mua ít của cả đội có vẻ khó hiểu. Hãy thử theo dõi đủ năm ô trang bị từ cuối vòng trước đến lúc bắt đầu vòng sau để nhận ra khác biệt.',
        'ban-do-va-chien-thuat' => 'Trước khi vào trận, hai đội có thể lần lượt loại và chọn bản đồ. Hãy ghi lại đội chọn từng bản đồ và đâu là ván quyết định nếu cần chơi tiếp. Trong trận, khi xem lại một pha di chuyển, nhớ kiểm tra đội đang ở bên nào vì hai bên có thể đã đổi vai sau giờ nghỉ.',
        'chi-so-cs2' => 'Một tuyển thủ chơi cả ba bản đồ có nhiều cơ hội tích lũy số lần hạ đối thủ hơn người kết thúc trận sau hai ván. Khi đọc một bảng so sánh, hãy xem tổng số vòng đã chơi và cách tính chỉ số theo vòng. Giữ tên bản đồ bên cạnh con số nếu bạn chỉ xét một ván.',
        'giai-dau-cs2' => 'Cùng một tên giải có thể xuất hiện ở nhiều mùa hoặc nhiều vòng loại khu vực. Để tìm lại hành trình của một đội, hãy bắt đầu từ ngày đội đó ra sân rồi xác định giai đoạn trên nhánh đấu. Khi tra bảng xếp hạng, bạn còn cần biết các trận vòng loại có được tính vào bảng ấy hay không.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s186_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s186_intro_added', 1);
        }
    }
});

<?php
defined('ABSPATH') || exit;

function s185_words_vi(string $text): string
{
    return trim(strtr($text, array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Seed Stage' => 'Vòng hạt giống', 'Group Stage' => 'Vòng bảng', 'Swiss Stage' => 'Vòng Thuỵ Sĩ', 'Regular Season' => 'Vòng chính', 'Group ' => 'Bảng ', 'Playoffs' => 'Playoff')));
}

function s185_ui_event(array $e): string
{
    $round = s185_words_vi($e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? ''));
    $mid = $e['state'] === 'ns' ? s185_time('H:i', $e['ts']) : s185_event_score($e);
    $under = $e['state'] === 'ns' || $e['state'] === 'ft' ? s185_time('d/m', $e['ts']) : $e['label'];
    return s185_event_open($e, 's185-ford')
        . '<span class="s185-ford-left"><b' . ($e['home']['win'] ? ' class="s185-ford-won"' : '') . '>' . esc_html(trim($e['home']['name'])) . '</b><small>' . esc_html($e['league']['name']) . '</small></span>'
        . '<span class="s185-ford-mid"><strong>' . esc_html($mid) . '</strong><small>' . esc_html($under) . '</small></span>'
        . '<span class="s185-ford-right"><b' . ($e['away']['win'] ? ' class="s185-ford-won"' : '') . '>' . esc_html(trim($e['away']['name'])) . '</b><small>' . esc_html(trim(($e['format'] ?? '') . ' ' . $round)) . '</small></span>'
        . s185_event_close($e);
}

function s185_ui_post(array $p): string
{
    return '<article class="s185-shore"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s185_time('c', $p['ts'])) . '">' . esc_html(s185_time('d/m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span></a></article>';
}

function s185_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s185-sheetpage-head"><div class="s185-sheetpage-head-in"><div>' . s185_crumbs() . '<h1 class="s185-sheetpage-title">' . esc_html($title) . '</h1></div><div class="s185-sheetpage-right">' . ($lead !== '' ? '<p class="s185-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></div></header>';
}

function s185_scales(array $rank): string
{
    $top = 1;
    foreach ($rank as $t) {
        $top = max($top, $t['w'], $t['l']);
    }
    $html = '';
    foreach ($rank as $t) {
        $w = round(100 * $t['w'] / $top, 1);
        $html .= '<li><svg class="s185-scale-win" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><rect x="' . (100 - $w) . '" width="' . $w . '" height="10"/></svg><b class="s185-scale-w">' . $t['w'] . '</b><span>' . esc_html(trim($t['team']['name'])) . '</span><b class="s185-scale-l">' . $t['l'] . '</b><svg class="s185-scale-loss" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><rect width="' . round(100 * $t['l'] / $top, 1) . '" height="10"/></svg></li>';
    }
    return $html === '' ? '' : '<ol class="s185-scales">' . $html . '</ol>';
}

function s185_cups(array $leagues, int $max): string
{
    $set = array();
    foreach ($leagues as $l) {
        $key = $l['league']['name'] . $l['season'];
        $set[$key] ??= $l;
        $set[$key]['from'] = min($set[$key]['from'], $l['from']);
        $set[$key]['to'] = max($set[$key]['to'], $l['to']);
    }
    $set = array_filter($set, fn ($l) => $l['to'] > time() - 12 * HOUR_IN_SECONDS);
    uasort($set, fn ($a, $b) => $a['from'] <=> $b['from']);
    $html = '';
    foreach (array_slice($set, 0, $max) as $l) {
        $html .= '<li><b>' . esc_html($l['league']['name']) . '</b><span>' . esc_html(trim(str_replace('Season ', 'Mùa ', $l['season']) . (preg_match('/^[SABCD]$/', $l['tier']) ? ', hạng ' . $l['tier'] : ''), ', ')) . '</span><span>' . ($l['from'] < time() ? 'đang đánh, tới ' : 'từ ' . s185_time('d/m', $l['from']) . ' tới ') . s185_time('d/m', $l['to']) . '</span></li>';
    }
    return $html === '' ? '' : '<ul class="s185-cups">' . $html . '</ul>';
}

add_action('s185_content_imported', static function () {
    $copy = array(
        'co-che-dota' => 'Bạn vừa xem một đội thắng ván đầu ở nửa bản đồ này rồi sang ván kế lại thấy họ đứng phía bên kia. Hãy theo tên đội trên khung tỷ số trước khi nhìn màu quân. Mục này dành cho những thay đổi giữa các ván mà người mới xem dễ nhầm với việc hai đội bị đảo tên trên lịch.',
        'vai-tro-dota' => 'Đường một tuyển thủ đi ở những phút đầu chỉ cho bạn biết anh ấy đang có mặt ở đâu. Muốn hiểu vai trò của người ấy, thử theo thêm vài đợt lính để xem ai được nhường phần lớn tài nguyên và ai rời đường để hỗ trợ đồng đội. Những câu hỏi như vậy giúp bạn đọc cách hai bên phân công trong ván.',
        'chi-so-dota' => 'Khi nghe bình luận viên nói một đội đang dẫn, hãy để ý con số họ vừa nhắc đến. Dẫn về số mạng trong ván hiện tại và dẫn về số ván trong cả loạt là hai lợi thế khác nhau. Bạn có thể bắt đầu bằng cách ghi tên chỉ số bên cạnh từng con số thay vì chỉ chép một cặp tỷ số.',
        'giai-dota' => 'Muốn biết vì sao hai đội vừa gặp ở vòng bảng lại có lịch đấu tiếp, hãy đặt hai ngày thi đấu cạnh tên vòng. Sau đó xem cuộc gặp mới thuộc giai đoạn nào của giải. Đừng chỉ dựa vào tên nhà tổ chức vì nhiều mùa hoặc nhiều vòng loại có thể dùng chung phần đầu của tên giải.',
        'tinh-huong-dota' => 'Kênh bình luận chuyển sang bàn phân tích mà bảng vẫn ghi đang đấu. Bạn vừa xem xong một ván hay cả loạt đã kết thúc? Hãy kiểm tra thể thức và số ván mỗi đội đã thắng. Mục này dành cho những lúc hình ảnh trên sóng, lời bình và trạng thái trên lịch chưa khớp với nhau ngay lập tức.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s185_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s185_intro_added', 1);
        }
    }
});

// Prioritize the local typefaces used in the first viewport on this homepage.
add_action('wp_head', static function () {
    if (!is_front_page()) {
        return;
    }
    $fonts = array(
        'signika-latin.woff2',
        'manrope-latin.woff2',
        'manrope-vietnamese.woff2',
        'signika-vietnamese.woff2',
    );
    foreach ($fonts as $font) {
        $url = get_stylesheet_directory_uri() . '/assets/fonts/' . $font;
        echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url($url) . '">' . "\n";
    }
}, 0);

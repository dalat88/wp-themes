<?php
defined('ABSPATH') || exit;

function s148_ui_event(array $e): string
{
    $num = s148_event_score($e, '-');
    $side = fn (array $t) => '<span class="s148-banner-team' . ($t['win'] ? ' s148-banner-won' : '') . '"><i>' . s148_logo($t, 38) . '</i><span>' . esc_html($t['name']) . '</span></span>';
    $say = match ($e['state']) {
        'ns' => s148_time('d/m', $e['ts']),
        'ft' => $e['note'] !== '' ? $e['note'] : $e['label'],
        default => $e['label'],
    };
    return s148_event_open($e, 's148-banner')
        . $side($e['home'])
        . '<span class="s148-banner-plate"><b>' . esc_html($num === '-' ? s148_time('H:i', $e['ts']) : $num) . '</b><small>' . esc_html($say) . '</small></span>'
        . $side($e['away'])
        . s148_event_close($e);
}

function s148_ui_post(array $p): string
{
    return '<article class="s148-memo"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s148_time('c', $p['ts'])) . '">' . esc_html(s148_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s148_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s148-doorplate">' . s148_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s148_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s148-rod"><h3>' . s148_league_mark($l) . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '<small>' . esc_html($l['country']) . '</small></h3></header>';
}

function s148_club_line(string $label, ?array $e, int $id): string
{
    if (!$e) {
        return '';
    }
    $home = (int) $e['home']['id'] === $id;
    $them = $e[$home ? 'away' : 'home'];
    $num = s148_event_score($e, '-');
    $body = '<span>' . esc_html($label) . '</span><b>' . esc_html($num === '-' ? s148_time('H:i, d/m', $e['ts']) : $num) . '</b><span class="s148-club-foe">' . s148_logo($them, 24) . esc_html($them['name'] . ($home ? ', sân nhà' : ', sân khách')) . '</span>';
    return $e['url'] !== '' ? '<a class="s148-club-line" href="' . esc_url($e['url']) . '">' . $body . '</a>' : '<p class="s148-club-line">' . $body . '</p>';
}

function s148_club_card(array $r, ?array $stat, array $events, bool $open): string
{
    $t = $r['team'];
    $id = (int) $t['id'];
    $mine = array_filter($events, fn ($e) => (int) $e['home']['id'] === $id || (int) $e['away']['id'] === $id);
    $past = array_values(array_filter($mine, fn ($e) => $e['state'] === 'ft'));
    $next = array_values(array_filter($mine, fn ($e) => in_array($e['state'], array('live', 'ns'), true)));
    $facts = array('Điểm' => (int) $r['pts'], 'Thắng, hoà, thua' => (int) $r['w'] . ', ' . (int) $r['d'] . ', ' . (int) $r['l'], 'Bàn ghi, bàn thua' => (int) $r['gf'] . ', ' . (int) $r['ga']);
    if ($stat) {
        $facts['Trận sạch lưới'] = (int) $stat['clean'];
    }
    $rows = '';
    foreach ($facts as $k => $v) {
        $rows .= '<div><dt>' . esc_html($k) . '</dt><dd>' . esc_html((string) $v) . '</dd></div>';
    }
    $name = esc_html($t['name']);
    return '<article class="s148-club" id="tu-' . $id . '" data-club-card="' . $id . '"' . ($open ? '' : ' hidden') . '>'
        . '<header>' . s148_logo($t, 92) . '<div><p>Hạng ' . (int) $r['rk'] . '</p><h2>' . ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' . $name . '</a>' : $name) . '</h2>' . ($stat ? s148_form_marks(array_column(array_slice($stat['form'], -6), 'r')) : '') . '</div></header>'
        . '<dl>' . $rows . '</dl>'
        . s148_club_line('Trận tới', $next[0] ?? null, $id)
        . s148_club_line('Vừa đá', $past ? end($past) : null, $id)
        . '</article>';
}

add_action('s148_content_imported', static function () {
    $copy = array(
        'bo-may-clb' => 'Ai chọn huấn luyện viên và ai phụ trách tuyển cầu thủ? Khi đọc sơ đồ một câu lạc bộ, hãy tìm người đề xuất, người ký quyết định và người trực tiếp làm việc với đội. Cùng một chức danh giám đốc thể thao có thể gắn với những nhiệm vụ khác nhau tùy cách mỗi đội phân công công việc.',
        'tai-chinh-clb' => 'Một hợp đồng áo đấu kéo dài ba năm có thể xuất hiện trên báo với một con số duy nhất. Hãy tìm thời hạn, đồng tiền và điều kiện thưởng trước khi so với doanh thu một mùa. Các bài về tài chính đội bóng cần chỉ rõ phần nào đã ghi nhận và phần nào còn chờ thành tích.',
        'so-huu' => 'Bạn muốn biết ai có tiếng nói cuối cùng khi đội đổi tên hoặc chuyển sân? Hãy xem tỷ lệ biểu quyết, quyền bổ nhiệm và vai trò của hội viên bên cạnh tỷ lệ vốn góp. Tên một doanh nghiệp trên bảng quảng cáo ở sân nhà chỉ cho bạn biết một phần quan hệ của họ với đội bóng.',
        'doi-mot-va-doi-tre' => 'Từ lúc tập chung với đàn anh đến lần vào sân đầu tiên, một cầu thủ trẻ có thể trải qua nhiều đợt đăng ký. Chuyên mục giúp bạn lần theo các mốc ấy qua danh sách đội, lịch giải trẻ và biên bản từng trận. Hãy để ý đội nào đứng tên khi cầu thủ đang thi đấu theo hợp đồng cho mượn.',
        'doc-tin-clb' => 'Một tiêu đề ghi đội đã có tân binh nhưng phần thân chỉ nói đến cuộc gặp giữa hai bên. Hãy đọc lại động từ trong thông báo gốc, xem ai phát biểu và ngày nào lời nói đó xuất hiện. Chuyên mục dành cho bạn đọc muốn kiểm tra một tin về đội bóng trước khi chia sẻ cho hội cổ động viên.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s148_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s148_intro_added', 1);
        }
    }
});

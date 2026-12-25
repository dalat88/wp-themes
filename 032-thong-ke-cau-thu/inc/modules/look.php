<?php
defined('ABSPATH') || exit;

function s127_ui_event(array $e): string
{
    $score = s127_event_score($e);
    $open = $score === '–';
    $side = fn (array $t, string $at) => '<span class="s127-versus-side s127-versus-' . $at . ($t['win'] ? ' s127-versus-won' : '') . '">' . s127_logo($t, 44) . '<span>' . esc_html($t['name']) . '</span></span>';
    return s127_event_open($e, 's127-versus') . $side($e['home'], 'home') . '<span class="s127-versus-mid"><b>' . esc_html($open ? s127_time('H:i', $e['ts']) : $score) . '</b><small>' . esc_html($e['state'] === 'ns' ? s127_time('d/m', $e['ts']) : ($e['state'] === 'ft' ? 'Xong ' . s127_time('d/m', $e['ts']) : $e['label'])) . '</small></span>' . $side($e['away'], 'away') . s127_event_close($e);
}

function s127_ui_post(array $p): string
{
    return '<article class="s127-back"><a href="' . esc_url($p['url']) . '"><p>' . esc_html($p['cat']) . '</p><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s127_time('c', $p['ts'])) . '">' . esc_html(s127_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s127_foil(int $league): string
{
    return 's127-foil-' . ((int) array_search($league, array_map('intval', S127_SITE['top_leagues']), true) % 6);
}

function s127_card(array $p, string $foil, string $set = ''): string
{
    $goals = (int) $p['goals'];
    $club = $p['club'];
    $name = esc_html((string) $p['name']);
    $photo = $p['photo'] !== '' ? '<img class="s127-plate-photo" src="' . esc_url($p['photo']) . '" alt="" width="128" height="128" loading="lazy" decoding="async">' : '';
    $rows = '';
    foreach (array('Trận' => (int) $p['apps'], 'Kiến tạo' => (int) $p['assists'], 'Phút/bàn' => $goals ? s127_number((int) $p['mins'] / $goals) : '–') as $key => $value) {
        $rows .= '<div><dt>' . $key . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<article class="s127-plate ' . $foil . '"><p class="s127-plate-goals"><b>' . $goals . '</b><span>bàn</span></p>' . s127_logo($club, 34) . '<div class="s127-plate-window">' . $photo . '</div><h3 class="s127-plate-name">' . $name . '</h3><p class="s127-plate-club">' . ($club['url'] !== '' ? '<a href="' . esc_url($club['url']) . '">' . esc_html($club['name']) . '</a>' : esc_html($club['name'])) . ($set !== '' ? ' <span>' . esc_html($set) . '</span>' : '') . '</p><dl class="s127-plate-stats">' . $rows . '</dl></article>';
}

function s127_scorer_table(array $items): string
{
    $html = '';
    $foils = 0;
    foreach ($items as $p) {
        $html .= s127_card($p, $foils < 3 ? 's127-foil-0' : 's127-foil-3');
        $foils++;
    }
    return '<div class="s127-album">' . $html . '</div>';
}

function s127_top_next(int $max): array
{
    $top = array_flip(S127_SITE['top_leagues']);
    $items = array_values(array_filter(s127_fb_hot(1000)['items'], fn ($e) => $e['state'] === 'ns' && isset($top[$e['league']['id']])));
    usort($items, fn ($a, $b) => array(s127_time('Y-m-d', $a['ts']), -$a['hot']) <=> array(s127_time('Y-m-d', $b['ts']), -$b['hot']));
    return array_slice($items, 0, $max);
}

function s127_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s127-folio-head"><div class="s127-folio-card">' . s127_crumbs() . '<h1 class="s127-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s127-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

add_action('s127_content_imported', static function () {
    $copy = array(
        'chuan-so-sanh' => 'Bạn muốn biết ai ghi nhiều bàn nhất hay ai cần ít thời gian nhất để ghi một bàn? Hãy chọn câu hỏi trước khi xếp các thẻ cạnh nhau. Sau đó kiểm tra giải, mùa và số trận nguồn đã cập nhật. Cùng tên một giải vẫn có thể xuất hiện trên hai ảnh chụp cách nhau nhiều vòng, khi ấy phép so cần thêm mốc thời gian.',
        'tan-cong' => 'Một tiền đạo vào thay ở cuối trận có thể ghi bàn ngay lần chạm bóng đầu tiên. Khi đọc thẻ của anh bên cạnh người đá chính, hãy nhìn cả số lần ra sân lẫn số phút bình quân cho một bàn. Chuyên mục này dành cho cách đọc những con số phía sau một pha dứt điểm mà bạn còn nhớ.',
        'kien-tao' => 'Bạn nhớ rõ một đường chuyền mở ra khoảng trống nhưng trên thẻ lại chưa có thêm kiến tạo. Hãy tìm tên người ghi bàn và phút diễn ra pha bóng rồi xem các lần chạm bóng ở giữa. Đường chuyền giúp đội thoát khỏi áp lực có thể đến sớm hơn nhiều so với đường chuyền cuối cùng trước cú sút.',
        'phong-ngu-thu-mon' => 'Khi một đội giữ sạch lưới mà hai thủ môn đều ra sân, bạn sẽ tính thành tích ấy cho ai? Trước hết cần xem thời điểm thay người và phạm vi thống kê đang đọc. Kết quả chung của cả đội chưa cho biết một cá nhân đã chơi bao lâu hay phải đối mặt với những cú dứt điểm nào trong thời gian có mặt trên sân.',
        'ho-so-mua-giai' => 'Một cái tên có thể đi cùng hai câu lạc bộ trong cùng một mùa. Để tìm lại thời điểm cầu thủ đổi màu áo, hãy ghi tên đội ở trận cuối bạn còn nhớ và ngày đầu tiên anh xuất hiện ở đội mới. Khi đọc lại thẻ, chú ý xem số liệu đang được chia theo giải hay theo từng câu lạc bộ.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s127_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s127_intro_added', 1);
        }
    }
});

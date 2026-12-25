<?php
defined('ABSPATH') || exit;

function s184_phase(array $e): string
{
    return trim(strtr($e['round'] !== '' ? $e['round'] : (string) ($e['stage'] ?? ''), array('Grand Chung kết' => 'Chung kết tổng', 'Upper Bracket' => 'Nhánh thắng', 'Lower Bracket' => 'Nhánh thua', 'kếts' => 'kết', 'Group Ascend' => 'Nhóm Ascend', 'Group Nirvana' => 'Nhóm Nirvana', 'Group Stage' => 'Vòng bảng')));
}

function s184_clouds(string $class): string
{
    $html = '';
    foreach (array(0, 240, 480, 720, 960, 1200) as $x) {
        $html .= '<path d="M' . $x . ' 70h240V52a22 22 0 0 0-34-14 30 30 0 0 0-52-14 38 38 0 0 0-70 8 26 26 0 0 0-46 12 20 20 0 0 0-38 8z"/><path class="s184-cloud-curl" d="M' . ($x + 96) . ' 56a17 17 0 1 1 17 15M' . ($x + 168) . ' 58a13 13 0 1 1 13 11"/>';
    }
    return '<svg class="s184-clouds ' . esc_attr($class) . '" viewBox="0 0 1440 70" preserveAspectRatio="xMidYMax slice" aria-hidden="true">' . $html . '</svg>';
}

function s184_ui_event(array $e): string
{
    $name = fn (array $t) => '<span' . ($t['win'] ? ' class="s184-gate-won"' : '') . '>' . esc_html(trim($t['name'])) . '</span>';
    return s184_event_open($e, 's184-gate')
        . '<time datetime="' . esc_attr(s184_time('c', $e['ts'])) . '">' . esc_html(s184_time('d/m', $e['ts'])) . '</time>'
        . '<strong>' . esc_html($e['state'] === 'ns' ? s184_time('H:i', $e['ts']) : s184_event_score($e)) . '</strong>'
        . '<span class="s184-gate-names">' . $name($e['home']) . $name($e['away']) . '</span>'
        . '<small>' . esc_html(trim(($e['state'] === 'ft' || $e['state'] === 'ns' ? '' : $e['label'] . ', ') . ($e['format'] ?? '') . ' ' . s184_phase($e))) . '</small>'
        . s184_event_close($e);
}

function s184_ui_post(array $p): string
{
    return '<article class="s184-leaf"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . ' <time datetime="' . esc_attr(s184_time('c', $p['ts'])) . '">' . esc_html(s184_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s184_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s184-canvas-head">' . s184_crumbs() . '<h1 class="s184-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s184-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . s184_clouds('s184-heading-cloud') . '</header>';
}

function s184_plaque(array $e): string
{
    $row = fn (array $t) => '<span' . ($t['win'] ? ' class="s184-plaque-won"' : '') . '><span>' . esc_html(trim($t['name'])) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return '<li>' . s184_event_open($e, 's184-plaque') . '<small>' . esc_html(s184_phase($e) . ', ' . s184_time($e['state'] === 'ns' ? 'H:i d/m' : 'd/m', $e['ts'])) . '</small>' . $row($e['home']) . $row($e['away']) . s184_event_close($e) . '</li>';
}

function s184_moon(array $row): string
{
    $n = $row['w'] + $row['l'];
    $share = round(100 * $row['w'] / max(1, $n));
    $id = 's184-moon-' . substr(md5($row['team']['id']), 0, 8);
    return '<li><svg viewBox="0 0 100 100" role="img" aria-label="' . esc_attr($share . '% loạt thắng') . '"><defs><clipPath id="' . $id . '"><rect y="' . (100 - $share) . '" width="100" height="' . $share . '"/></clipPath></defs><circle class="s184-moon-back" cx="50" cy="50" r="48"/><circle class="s184-moon-lit" cx="50" cy="50" r="48" clip-path="url(#' . $id . ')"/></svg><b>' . $share . '%</b><span>' . esc_html(trim($row['team']['name'])) . '</span><small>' . $row['w'] . ' thắng, ' . $row['l'] . ' thua</small></li>';
}

function s184_silk(array $stages): string
{
    $html = '';
    foreach (array_reverse(array_slice($stages, 0, 5)) as $s) {
        $html .= '<li><h3>' . esc_html(s184_phase(array('round' => '', 'stage' => $s['stage']))) . '</h3><p>' . esc_html($s['season']) . '</p><p>' . s184_time('d/m', $s['from']) . ' đến ' . s184_time('d/m', $s['to']) . ', ' . $s['games'] . ' loạt</p></li>';
    }
    return $html === '' ? '' : '<div class="s184-silk"><svg viewBox="0 0 1440 170" preserveAspectRatio="none" aria-hidden="true"><path class="s184-silk-back" d="M-20 120C200 10 380 10 600 90S1060 170 1460 40"/><path class="s184-silk-front" d="M-20 96C200-6 380-2 600 74S1060 148 1460 18"/></svg><ol>' . $html . '</ol></div>';
}

add_action('s184_content_imported', static function () {
    $copy = array(
        'tong-quan-lpl' => 'Tìm lại một mùa LPL bắt đầu từ việc đặt các chặng cạnh nhau theo ngày. Một cái tên như Split 3 còn có thể xuất hiện ở nhiều dòng vì mỗi dòng nói về một giai đoạn. Nhóm Tổng quan dành cho những bài giúp người đọc tìm vị trí của trận mình nhớ trong lịch chung của mùa ấy.',
        'vong-dau-lpl' => 'Muốn biết vì sao đội thua một loạt vẫn còn cơ hội thi đấu, hãy tìm tên nhánh ghi cạnh tỷ số. Những bài về vòng đấu và playoff lần theo từng cặp từ trận trước đến trận sau, chỉ ra lúc nào đội chuyển nhánh và lúc nào kết quả một loạt đã khép lại hành trình ở chặng đó.',
        'loi-choi-lpl' => 'Một đội có thể rời đường để tập trung quanh mục tiêu lớn trong khi đối thủ tiếp tục đẩy trụ ở cánh xa. Khi đọc phân tích lối chơi, thử dừng hình ngay trước lúc hai bên di chuyển. Vị trí đợt lính và tầm nhìn quanh mục tiêu giúp bạn cân nhắc những lựa chọn mà mỗi đội có lúc ấy.',
        'tuyen-thu-lpl' => 'Tên đội giữ nguyên qua nhiều mùa, còn người đảm nhiệm một vị trí có thể thay đổi ngay giữa hai loạt. Nhóm bài về tuyển thủ và đội giúp bạn tìm lại đội hình gắn với một chặng cụ thể. Khi tra một pha xử lý cũ, hãy giữ thêm số ván để nhận diện đúng người có mặt lúc đó.',
        'theo-doi-lpl' => 'Bạn bắt đầu xem khi hai đội vừa bước vào ván ba và muốn biết chuyện gì xảy ra từ đầu buổi. Mục Theo dõi LPL dành cho cách tìm lại giờ bắt đầu, đọc kết quả hai ván trước và kiểm tra tên vòng. Những chi tiết này còn giúp bạn ghép đúng các phần khi video bị chia nhỏ.',
        'khai-niem-trong-tran-lpl' => 'Một lời bình có thể nhắc cùng lúc tỷ số ván, số điểm hạ gục và chênh lệch vàng. Các con số này thay đổi ở những thời điểm khác nhau. Mục Khái niệm trong trận giải thích từng cách đếm bằng tình huống trên sân đấu và giúp bạn nhận ra số nào được giữ lại khi hai đội sang ván mới.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s184_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s184_intro_added', 1);
        }
    }
});

/* The results archive can contain absolute links from an earlier Local site. */
add_filter('clean_url', static function ($url, $original, $context) {
    if ($context !== 'display' || !preg_match('~^https?://t044[.]localhost:8960(/tran-dau/[0-9]{8}-[0-9]+-[a-z0-9-]+/?)$~D', $original, $path)) {
        return $url;
    }
    return esc_attr(home_url($path[1]));
}, 10, 3);

<?php
defined('ABSPATH') || exit;

function s115_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s115-ride-stop' . ($t['win'] ? ' s115-ride-won' : '') . '"><i>' . s115_logo($t, 22) . '</i><span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    $venue = explode(',', $e['venue'])[0];
    $note = s115_when($e);
    return s115_event_open($e, 's115-ride')
        . '<span class="s115-ride-time"><b>' . esc_html(s115_time('H:i', $e['ts'])) . '</b><small>' . esc_html($note) . '</small></span>'
        . '<span class="s115-ride-route">' . $side($e['home']) . $side($e['away']) . '</span>'
        . ($venue !== '' ? '<span class="s115-ride-venue">' . esc_html($venue) . '</span>' : '')
        . s115_event_close($e);
}

function s115_ui_post(array $p): string
{
    $cats = array_column(s115_post_cats(), 'name');
    $line = 1 + (int) array_search($p['cat'], $cats, true) % 5;
    return '<article class="s115-press s115-press-' . $line . '"><a href="' . esc_url($p['url']) . '"><span class="s115-press-line">' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s115_time('c', $p['ts'])) . '">' . esc_html(s115_time('d/m/Y', $p['ts'])) . '</time></a></article>';
}

function s115_round_url(string $round): string
{
    return s115_view_link(s115_view_key('rounds', array('league' => 39)), s115_slug($round));
}

function s115_round_span(array $items): string
{
    $times = array_column($items, 'ts');
    $from = min($times);
    $to = max($times);
    return s115_time('d/m', $from) === s115_time('d/m', $to) ? s115_time('d/m', $from) : s115_time('d/m', $from) . ' đến ' . s115_time('d/m', $to);
}

function s115_tube(array $rounds, string $now): string
{
    if (!$rounds) {
        return '';
    }
    $html = '';
    $past = true;
    $names = array_map('strval', array_keys($rounds));
    usort($names, fn ($a, $b) => (int) preg_replace('/\D+/', '', $a) <=> (int) preg_replace('/\D+/', '', $b));
    $half = (int) ceil(count($names) / 2);
    foreach (array_chunk($names, $half) as $row) {
        $html .= '<ol>';
        foreach ($row as $name) {
            $here = $name === $now;
            $past = $past && !$here;
            $num = preg_replace('/^Vòng (?=\d+$)/u', '', $name);
            $html .= '<li' . ($past ? ' class="s115-tube-past"' : '') . '><a href="' . esc_url(s115_round_url($name)) . '"' . ($here ? ' aria-current="true"' : '') . ' aria-label="' . esc_attr($name . ', ' . s115_round_span($rounds[$name])) . '"><b>' . esc_html((string) $num) . '</b><small>' . esc_html(s115_time('d/m', min(array_column($rounds[$name], 'ts')))) . '</small></a></li>';
        }
        $html .= '</ol>';
    }
    return '<nav class="s115-tube" aria-label="Các vòng đấu trong mùa" data-scroll>' . $html . '</nav>';
}

function s115_station(string $title, string $note, string $body, string $link = '', string $label = '', string $class = ''): string
{
    return $body === '' ? '' : '<section class="s115-station' . ($class !== '' ? ' ' . $class : '') . '"><header class="s115-station-sign"><h2>' . esc_html($title) . '</h2>' . ($note !== '' ? '<p>' . esc_html($note) . '</p>' : '') . ($link !== '' ? '<a href="' . esc_url($link) . '">' . esc_html($label) . s115_icon('go', 16) . '</a>' : '') . '</header><div class="s115-station-body">' . $body . '</div></section>';
}

function s115_round_days(array $items): string
{
    $html = '';
    foreach (s115_event_days($items) as $day => $list) {
        $html .= '<section class="s115-halt"><h3>' . esc_html(s115_day_label($day)) . '</h3><div class="s115-rides">' . implode('', array_map('s115_ui_event', $list)) . '</div></section>';
    }
    return $html;
}

function s115_when(array $e): string
{
    if ($e['state'] === 'ns') {
        return s115_time('d/m', $e['ts']);
    }
    if ($e['state'] !== 'ft' || s115_time('Y-m-d', $e['ts']) === s115_day()) {
        return $e['label'];
    }
    return s115_time(time() - $e['ts'] > 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
}

add_action('s115_content_imported', static function () {
    $copy = array(
        'khung-lich-mua-giai' => 'Nếu đang định dành vài tối cho bóng đá Anh, hãy bắt đầu từ khoảng ngày bạn rảnh. Một vòng có thể trải sang đầu tuần sau, còn giữa hai cuối tuần lại có thêm loạt trận giữa tuần. Nhóm Khung lịch mùa giải dành cho những câu hỏi về cách sắp các vòng và quãng nghỉ giữa hai lần ra sân.',
        'gio-da-va-truyen-hinh' => 'Hai chiếc đồng hồ trên màn hình có thể cùng đúng. Một chiếc báo giờ chương trình bắt đầu, chiếc kia ghi lúc trọng tài dự kiến cho bóng lăn. Khi đặt lịch xem, hãy kiểm tra cả múi giờ và ngày tại Việt Nam. Những trận muộn ở Anh thường khiến người xem phải lật sang ngày kế tiếp.',
        'hoan-va-da-bu' => 'Bạn nhớ một trận ở vòng cũ nhưng lại thấy tên hai đội trong lịch giữa tuần này. Hãy xem số vòng, sân đấu và ngày mới để nhận ra buổi đá bù. Chuyên mục này dành cho việc lần theo những thay đổi ấy, từ lúc trận được báo hoãn đến khi có lịch thay thế. Khi lưu lại lịch, nhớ sửa cả lời nhắc trên điện thoại.',
        'derby-va-tran-lon' => 'Một trận derby có thể được nhắc tới từ nhiều tuần trước khi hai đội ra sân. Để tìm đúng trận, hãy ghi tên đội làm chủ nhà rồi đối chiếu sân và số vòng. Nếu bạn quan tâm đến thể lực hai bên, thử xem thêm mỗi đội được nghỉ bao lâu sau trận gần nhất. Hãy tính cả những trận cúp xen giữa tuần.',
        'luat-va-cuoc-dua' => 'Khi hai đội bằng điểm, bạn thường nhìn ngay sang hiệu số. Còn khi họ đá lệch số trận, điều nên kiểm tra trước là những buổi đá bù còn lại. Nhóm bài này dành cho cách đọc cuộc đua theo từng vòng và cách nhận ra những chênh lệch đến từ lịch thi đấu. Chỉ cần một trận đá bù là thứ tự hai đội có thể đổi.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s115_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s115_intro_added', 1);
        }
    }
});

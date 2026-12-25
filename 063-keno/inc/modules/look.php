<?php
defined('ABSPATH') || exit;

function s166_arc(float $radius, float $from, float $to, int $centre = 200): string
{
    $at = fn (float $deg) => round($centre + $radius * sin(deg2rad($deg)), 1) . ' ' . round($centre - $radius * cos(deg2rad($deg)), 1);
    return 'M' . $at($from) . 'A' . $radius . ' ' . $radius . ' 0 ' . ($to - $from > 180 ? 1 : 0) . ' 1 ' . $at($to);
}

function s166_ui_post(array $p): string
{
    $cats = array_column(s166_post_cats(), 'name');
    $here = array_search($p['cat'], $cats, true);
    $ring = '';
    foreach ($cats as $i => $name) {
        $step = 360 / max(1, count($cats));
        $ring .= '<path d="' . s166_arc(150, $i * $step + 9, ($i + 1) * $step - 9) . '"' . ($i === $here ? ' class="s166-longread-on"' : '') . '/>';
    }
    return '<article class="s166-longread"><a href="' . esc_url($p['url']) . '"><svg viewBox="0 0 400 400" aria-hidden="true">' . $ring . '</svg><span class="s166-longread-say"><h3>' . esc_html($p['title']) . '</h3><small>' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s166_time('c', $p['ts'])) . '">' . esc_html(s166_time('d/m/Y', $p['ts'])) . '</time></small></span></a></article>';
}

function s166_clock_attrs(array $list): string
{
    $plan = $list['plan'];
    if (empty($plan['every_minutes']) || empty($plan['first']) || !$list['next']) {
        return '';
    }
    $at = fn (string $time) => (new DateTimeImmutable(s166_day() . ' ' . $time, s166_zone()))->getTimestamp();
    return ' data-clock data-next="' . (int) $list['next'] . '" data-step="' . (int) $plan['every_minutes'] * 60 . '" data-open="' . $at((string) $plan['first']) . '" data-last="' . $at((string) $plan['last']) . '"';
}

function s166_clock(array $list): string
{
    $attrs = s166_clock_attrs($list);
    if ($attrs === '') {
        return '';
    }
    $many = (int) $list['plan']['every_minutes'];
    $rings = $marks = '';
    for ($i = 0; $i < $many; $i++) {
        $step = 360 / $many;
        $path = s166_arc(168, $i * $step + 2.5, ($i + 1) * $step - 2.5);
        $rings .= '<path class="s166-clock-rest" d="' . $path . '"/><path class="s166-clock-fill" data-part pathLength="1" d="' . $path . '"/>';
        $deg = deg2rad(($i + 1) * $step);
        $marks .= '<text x="' . round(200 + 128 * sin($deg), 1) . '" y="' . round(200 - 128 * cos($deg), 1) . '">' . ($i + 1) . '</text>';
    }
    $per = intdiv((int) (strtotime($list['plan']['last']) - strtotime($list['plan']['first'])), $many * 60) + 1;
    return '<section class="s166-clock"' . $attrs . ' aria-label="' . esc_attr('Kỳ ' . $list['name'] . ' kế tiếp lúc ' . s166_time('H:i', $list['next'])) . '"><div class="s166-clock-face"><svg viewBox="0 0 400 400" aria-hidden="true">' . $rings . $marks . '</svg><p><span data-word>Kỳ kế tiếp sau</span><b data-left>' . esc_html(s166_time('H:i', $list['next'])) . '</b><span>Quay lúc <time data-at>' . esc_html(s166_time('H:i', $list['next'])) . '</time></span></p></div><p class="s166-clock-note">' . esc_html($list['name']) . ' quay mỗi ' . $many . ' phút, từ ' . esc_html($list['plan']['first']) . ' tới ' . esc_html($list['plan']['last']) . ', tức ' . $per . ' kỳ một ngày.</p></section>';
}

function s166_countdown(int $ts, string $label): string
{
    foreach (array('keno', 'bingo18') as $game) {
        if (str_starts_with($label, S166_VIETLOTT[$game][0])) {
            return s166_clock(s166_vl($game, 1));
        }
    }
    return $ts ? '<p class="s166-soon">' . esc_html($label) . ' <b>' . esc_html(s166_time('H:i', $ts)) . '</b> ' . esc_html(mb_strtolower(s166_day_label(s166_time('Y-m-d', $ts)))) . '</p>' : '';
}

function s166_split(int $a, int $b, string $left, string $right, string $key): string
{
    $sum = max(1, $a + $b);
    return '<div class="s166-split" data-split="' . esc_attr($key) . '"><span>' . esc_html($left) . ' <b data-a>' . $a . '</b></span><meter min="0" max="' . $sum . '" value="' . $a . '">' . $a . '</meter><span><b data-b>' . $b . '</b> ' . esc_html($right) . '</span></div>';
}

function s166_lamps(array $draw): string
{
    $html = '';
    for ($i = 1; $i <= 80; $i++) {
        $n = sprintf('%02d', $i);
        $on = in_array($n, $draw['numbers'], true);
        $html .= '<li data-lamp="' . $n . '"' . ($on ? ' class="s166-is-lit"' : '') . '>' . $n . '</li>';
    }
    $even = count(array_filter($draw['numbers'], fn ($n) => (int) $n % 2 === 0));
    $low = count(array_filter($draw['numbers'], fn ($n) => (int) $n <= 40));
    $all = count($draw['numbers']);
    return '<p class="s166-sr">Các số đã ra: <span data-say>' . esc_html(implode(' ', $draw['numbers'])) . '</span></p><ol class="s166-lamps" aria-hidden="true">' . $html . '</ol><div class="s166-splits">' . s166_split($even, $all - $even, 'Chẵn', 'lẻ', 'even') . s166_split($low, $all - $low, 'Nhỏ 01-40', 'lớn 41-80', 'low') . '</div>';
}

function s166_draw_name(array $draw): string
{
    $text = '<b data-ky>#' . esc_html($draw['ky']) . '</b>';
    return '<p class="s166-draw-name">' . ($draw['url'] !== '' ? '<a data-go href="' . esc_url($draw['url']) . '">Kỳ ' . $text . '</a>' : '<span>Kỳ ' . $text . '</span>') . '<time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s166_weekday($draw['day']) . ', ' . s166_time('d/m/Y', s166_day_ts($draw['day']))) . '</time></p>';
}

function s166_dice(array $draw): string
{
    $spots = array(1 => array(5), 2 => array(1, 9), 3 => array(1, 5, 9), 4 => array(1, 3, 7, 9), 5 => array(1, 3, 5, 7, 9), 6 => array(1, 3, 4, 6, 7, 9));
    $html = '';
    foreach ($draw['numbers'] as $n) {
        $dots = '';
        foreach ($spots[(int) $n] ?? array() as $at) {
            $dots .= '<circle cx="' . (14 + 18 * (($at - 1) % 3)) . '" cy="' . (14 + 18 * intdiv($at - 1, 3)) . '" r="6"/>';
        }
        $html .= '<li><svg viewBox="0 0 64 64" aria-hidden="true">' . $dots . '</svg><span class="s166-sr">' . esc_html($n) . '</span></li>';
    }
    return '<div class="s166-dice-row"><ol class="s166-dice">' . $html . '</ol>' . ($draw['total'] !== null ? '<p>Tổng <b>' . (int) $draw['total'] . '</b>' . ($draw['size'] !== '' ? ', ' . esc_html(mb_strtolower($draw['size'])) : '') . '</p>' : '') . '</div>';
}

function s166_ui_draw(string $game, array $draw): string
{
    $body = match (true) {
        $game === 'keno' => s166_lamps($draw),
        $game === 'bingo18' => s166_dice($draw),
        (bool) $draw['numbers'] => s166_balls($draw['numbers'], $draw['special']),
        default => s166_sets($draw['sets']),
    };
    $money = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $money .= '<p class="s166-pot">Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . ' <b>' . esc_html(s166_money($v)) . '</b></p>';
    }
    return '<article class="s166-draw s166-draw-' . esc_attr($game) . '">' . s166_draw_name($draw) . $body . $money . s166_pot_note($draw) . '</article>';
}

function s166_mini(array $draw, bool $here): string
{
    $path = '';
    foreach ($draw['numbers'] as $n) {
        $i = (int) $n - 1;
        $path .= 'M' . (6 + 10 * ($i % 10)) . ' ' . (6 + 10 * intdiv($i, 10)) . 'h.01';
    }
    $rest = '';
    for ($y = 0; $y < 8; $y++) {
        $rest .= 'M6 ' . (6 + 10 * $y) . 'h90.1';
    }
    return '<li><button type="button" data-show="' . esc_attr(implode(' ', $draw['numbers'])) . '" data-name="#' . esc_attr($draw['ky']) . '" data-link="' . esc_url($draw['url']) . '" aria-pressed="' . ($here ? 'true' : 'false') . '"><svg viewBox="0 0 102 82" aria-hidden="true"><path class="s166-mini-rest" d="' . $rest . '"/><path class="s166-mini-lit" d="' . $path . '"/></svg><span>#' . esc_html(substr($draw['ky'], -4)) . '</span><span class="s166-sr">, hiện kỳ này lên bảng</span></button></li>';
}

function s166_spokes(array $s): string
{
    $max = max(1, max($s['count']));
    $mean = array_sum($s['count']) / count($s['count']);
    $top = array_slice(array_keys($s['hot']), 0, 5);
    $size = fn (float $k) => 120 + 150 * $k / $max;
    $html = '';
    foreach ($s['count'] as $n => $k) {
        $deg = deg2rad(((int) $n - 0.5) * 4.5);
        $x = fn (float $r) => round(320 + $r * sin($deg), 1);
        $y = fn (float $r) => round(320 - $r * cos($deg), 1);
        $round = (int) $n % 10 === 0 ? ' class="s166-spoke-ten"' : '';
        $html .= '<g' . (in_array($n, $top) ? ' class="s166-spoke-top"' : '') . '><title>Số ' . $n . ': ' . $k . ' lần, vắng ' . $s['gap'][$n] . ' kỳ</title><line x1="' . $x(120) . '" y1="' . $y(120) . '" x2="' . $x($size($k)) . '" y2="' . $y($size($k)) . '"/><text x="' . $x(296) . '" y="' . $y(296) . '"' . $round . '>' . $n . '</text></g>';
    }
    return '<svg class="s166-spokes" viewBox="0 0 640 640" role="img" aria-label="Số lần ra của 80 số Keno trong ' . $s['draws'] . ' kỳ"><circle cx="320" cy="320" r="120"/><circle class="s166-spokes-mean" cx="320" cy="320" r="' . round($size($mean), 1) . '"/>' . $html . '<text class="s166-spokes-big" x="320" y="312">' . $s['draws'] . ' kỳ</text><text class="s166-spokes-say" x="320" y="348">vòng đứt: ' . s166_number($mean, 1) . ' lần</text></svg>';
}

function s166_top_rows(array $set, string $unit): string
{
    $html = '';
    foreach (array_slice($set, 0, 5, true) as $n => $k) {
        $html .= '<li><b>' . esc_html((string) $n) . '</b><span>' . (int) $k . ' ' . esc_html($unit) . '</span></li>';
    }
    return '<ol class="s166-ups">' . $html . '</ol>';
}

function s166_page_head(string $title, string $lead = '', string $side = ''): string
{
    $ring = '';
    for ($i = 0; $i < 8; $i++) {
        $ring .= '<path d="' . s166_arc(168, $i * 45 + 2.5, $i * 45 + 42.5) . '"/>';
    }
    return '<header class="s166-canvas-head">' . s166_crumbs() . '<h1 class="s166-canvas-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s166-canvas-lead">' . esc_html($lead) . '</p>' : '') . $side . '<svg class="s166-canvas-ring" viewBox="0 0 400 400" aria-hidden="true">' . $ring . '</svg></header>';
}

add_action('s166_content_imported', static function () {
    $copy = array(
        'luat-keno' => 'Khi lần đầu đọc kết quả, hãy phân biệt số lượng ô trên bảng, số ô được đánh dấu và số bạn đã chọn trên vé. Ba con số này có vai trò khác nhau. Bạn có thể bắt đầu bằng việc tìm mã kỳ, đối chiếu từng số trên vé với bảng rồi ghi lại có bao nhiêu số thực sự trùng.',
        'tra-thuong-theo-bac' => 'Để tra một dòng trong bảng giải, trước hết hãy đếm số lượng số bạn đã chọn cho kỳ đó. Tiếp theo, ghi riêng số lượng trùng với kết quả. Nếu bạn chỉ nhớ số trùng, rất dễ đọc nhầm sang bậc khác. Khi cần xác nhận giá trị giải, hãy dùng thể lệ do đơn vị phát hành công bố cho đúng thời điểm.',
        'chan-le-lon-nho' => 'Thử chia hai mươi số của một kỳ thành hai nhóm chẵn và lẻ. Cộng số lượng ở hai nhóm phải được hai mươi. Nếu thiếu một, dò lại từng ô sáng và kiểm tra xem bạn có bỏ qua số đứng đầu dãy hay không. Khi chuyển sang cách chia lớn nhỏ, hãy xem ngưỡng phân nhóm trước khi tự đếm.',
        'xac-suat-keno' => 'Câu hỏi một số có xuất hiện trong một kỳ khác với câu hỏi cả dãy bạn đang xem trùng bao nhiêu số. Trước khi đọc một phép tính, hãy xác định người viết xét một ô hay nhiều ô và đang nói về một kỳ hay cả chuỗi. Tần suất bạn đếm lại trên bảng cũ phụ thuộc vào chính khoảng kỳ đã chọn.',
        'xem-ket-qua-keno' => 'Nếu đang đối chiếu trên hai điện thoại, hãy đọc to mã kỳ ở đầu mỗi màn hình rồi mới đọc dãy số. Một bên có thể vừa nhận thêm kết quả trong lúc bên kia còn mở nguyên bảng cũ. Khi đã khớp kỳ, người cầm vé có thể đọc từng số để người nhìn bảng kiểm tra vị trí tương ứng.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s166_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s166_intro_added', 1);
        }
    }
});

<?php
defined('ABSPATH') || exit;

function s170_ui_post(array $p): string
{
    return '<article class="s170-writing"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s170_time('c', $p['ts'])) . '"><b>' . esc_html(s170_time('d', $p['ts'])) . '</b><span>' . esc_html(s170_time('m/Y', $p['ts'])) . '</span></time><div><h3>' . esc_html($p['title']) . '</h3><small>' . esc_html($p['cat']) . '</small></div></a></article>';
}

function s170_wave(string $class): string
{
    return '<svg class="' . esc_attr($class) . '" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22C120 4 240 4 360 22s240 18 360 0 240-18 360 0 240 18 360 0V40H0z"/></svg>';
}

function s170_tubes(array $count, array $gap = array()): string
{
    $max = max(1, max($count ?: array(1)));
    $deep = max(1, max($gap ?: array(1)));
    $mean = array_sum($count) / max(1, count($count));
    $sorted = $count;
    arsort($sorted);
    $fifth = count($count) > 12 ? array_values($sorted)[4] : $max;
    $line = round(100 - 86 * $mean / $max, 1);
    $html = '';
    foreach ($count as $n => $k) {
        $y = round(100 - 86 * $k / $max, 1);
        $html .= '<li' . ($k >= $fifth ? ' class="s170-is-high"' : '') . '><span class="s170-sr">Số ' . esc_html((string) $n) . ' ra ' . (int) $k . ' lần' . ($gap ? ', vắng ' . (int) $gap[$n] . ' kỳ' : '') . '</span><svg class="s170-tube" width="100%" aria-hidden="true"><title>Số ' . esc_html((string) $n) . ': ' . (int) $k . ' lần' . ($gap ? ', vắng ' . (int) $gap[$n] . ' kỳ' : '') . '</title><rect width="100%" height="100%"/><line class="s170-tube-glass" x1="50%" y1="4%" x2="50%" y2="90%"/><line class="s170-tube-water" x1="50%" y1="' . $y . '%" x2="50%" y2="100%"/><line class="s170-tube-mean" x1="0" y1="' . $line . '%" x2="100%" y2="' . $line . '%"/><circle cx="50%" cy="' . $y . '%" r="11.500"/><text x="50%" y="' . $y . '%">' . esc_html((string) $n) . '</text></svg>';
        if ($gap) {
            $d = round(6 + 70 * $gap[$n] / $deep, 1);
            $html .= '<svg class="s170-sink" width="100%" aria-hidden="true"><line x1="50%" y1="0" x2="50%" y2="' . $d . '%"/><circle cx="50%" cy="' . $d . '%" r="3.500"/><text x="50%" y="' . $d . '%" dy="17">' . (int) $gap[$n] . '</text></svg>';
        } else {
            $html .= '<b class="s170-tube-count" aria-hidden="true">' . (int) $k . '</b>';
        }
        $html .= '</li>';
    }
    return '<ol class="s170-tank s170-tank-' . count($count) . '">' . $html . '</ol>';
}

function s170_heat(array $count, string $word = 'lần'): string
{
    $mean = array_sum($count) / max(1, count($count));
    return '<p class="s170-pointer">Cột càng cao, số ra càng nhiều ' . esc_html($word) . '. Vạch đứt là mực trung bình ' . s170_number($mean, 1) . ' lần.</p>' . s170_tubes($count);
}

function s170_station(string $game, bool $here): string
{
    $s = s170_vl_stats($game, 60);
    if (!$s['draws']) {
        return '<div class="s170-station" data-station="' . esc_attr($game) . '"' . ($here ? '' : ' hidden') . '>' . s170_state($s, 'Nguồn chưa có kỳ nào để đếm.') . '</div>';
    }
    $top = (string) array_key_first($s['hot']);
    $low = (string) array_key_first($s['cold']);
    $mean = array_sum($s['count']) / count($s['count']);
    return '<div class="s170-station" data-station="' . esc_attr($game) . '"' . ($here ? '' : ' hidden') . '><dl class="s170-dials"><div><dt>Số kỳ đã đếm</dt><dd>' . (int) $s['draws'] . '<small>' . esc_html(s170_time('d/m', s170_day_ts($s['from'])) . ' tới ' . s170_time('d/m', s170_day_ts($s['to']))) . '</small></dd></div><div><dt>Mực trung bình</dt><dd>' . s170_number($mean, 1) . '<small>lần mỗi số</small></dd></div><div><dt>Cao nhất</dt><dd>' . esc_html($top) . '<small>' . (int) $s['hot'][$top] . ' lần</small></dd></div><div><dt>Vắng lâu nhất</dt><dd>' . esc_html($low) . '<small>' . (int) $s['cold'][$low] . ' kỳ</small></dd></div></dl><p class="s170-tank-say">Cột nước: số lần ra. Vạch đứt: mực trung bình.</p>' . s170_tubes($s['count'], $s['gap']) . '<p class="s170-sink-say">Dây chìm: số kỳ đang vắng, tính tới kỳ gần nhất.</p></div>';
}

function s170_flow(array $items): string
{
    $sums = array_reverse(array_map(fn ($d) => array_sum(array_map('intval', $d['numbers'])), array_filter($items, fn ($d) => (bool) $d['numbers'])));
    if (count($sums) < 3) {
        return '';
    }
    $low = min($sums);
    $high = max($sums);
    $step = 300 / (count($sums) - 1);
    $path = '';
    foreach ($sums as $i => $v) {
        $path .= ($i ? 'L' : 'M') . round($i * $step, 1) . ' ' . round(50 - 42 * ($v - $low) / max(1, $high - $low), 1);
    }
    return '<figure class="s170-flow"><svg viewBox="0 0 300 56" preserveAspectRatio="none" role="img" aria-label="Tổng các số qua ' . count($sums) . ' kỳ, thấp nhất ' . $low . ', cao nhất ' . $high . '"><path class="s170-flow-fill" d="' . $path . 'V56H0z"/><path class="s170-flow-line" d="' . $path . '"/></svg><figcaption>Tổng từ ' . $low . ' tới ' . $high . '</figcaption></figure>';
}

function s170_balls(array $numbers, string $special = '', string $class = ''): string
{
    $html = '';
    foreach ($numbers as $n) {
        $html .= '<li>' . esc_html($n) . '</li>';
    }
    if ($special !== '') {
        $html .= '<li class="s170-buoy-extra"><span class="s170-sr">Số đặc biệt </span>' . esc_html($special) . '</li>';
    }
    return '<ol class="s170-buoys' . ($class !== '' ? ' ' . esc_attr($class) : '') . '">' . $html . '</ol>';
}

function s170_ui_draw(string $game, array $draw): string
{
    $side = '';
    foreach ($draw['jackpots'] as $i => $v) {
        $side .= '<li>Jackpot' . (count($draw['jackpots']) > 1 ? ' ' . ($i + 1) : '') . '<b>' . esc_html(s170_money($v)) . '</b></li>';
    }
    if ($draw['numbers']) {
        $side .= '<li>Tổng các số<b>' . array_sum(array_map('intval', $draw['numbers'])) . '</b></li>';
        $side .= '<li>Số chẵn<b>' . count(array_filter($draw['numbers'], fn ($n) => (int) $n % 2 === 0)) . ' trên ' . count($draw['numbers']) . '</b></li>';
    }
    return '<article class="s170-sample s170-sample-' . esc_attr($game) . '"><p class="s170-sample-name"><b>Kỳ #' . esc_html($draw['ky']) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s170_weekday($draw['day']) . ', ' . s170_time('d/m/Y', s170_day_ts($draw['day']))) . '</time></p>' . ($draw['numbers'] ? s170_balls($draw['numbers'], $draw['special'], 's170-buoys-float') : s170_sets($draw['sets'])) . ($side !== '' ? '<ul class="s170-sample-side">' . $side . '</ul>' : '') . s170_pot_note($draw) . '</article>';
}

function s170_even_split(array $items, int $many): string
{
    $sets = array_fill(0, $many + 1, 0);
    foreach ($items as $d) {
        $sets[min($many, count(array_filter($d['numbers'], fn ($n) => (int) $n % 2 === 0)))]++;
    }
    $max = max(1, max($sets));
    $html = '';
    foreach ($sets as $n => $k) {
        $html .= '<li><span>' . $n . ' số chẵn</span><meter min="0" max="' . $max . '" value="' . $k . '">' . $k . '</meter><b>' . $k . ' kỳ</b></li>';
    }
    return '<ol class="s170-evens">' . $html . '</ol>';
}

function s170_pairs(array $items, int $max): string
{
    $pairs = array();
    foreach ($items as $d) {
        $set = $d['numbers'];
        sort($set);
        foreach ($set as $i => $a) {
            foreach (array_slice($set, $i + 1) as $b) {
                $pairs["$a $b"] = ($pairs["$a $b"] ?? 0) + 1;
            }
        }
    }
    arsort($pairs);
    $html = '';
    foreach (array_slice($pairs, 0, $max, true) as $pair => $k) {
        $html .= '<li>' . s170_balls(explode(' ', (string) $pair)) . '<span>' . $k . ' kỳ</span></li>';
    }
    return $html === '' ? '' : '<ol class="s170-pairs">' . $html . '</ol>';
}

function s170_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s170-view-head">' . s170_crumbs() . '<div class="s170-view-top"><h1 class="s170-view-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s170-view-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><div class="s170-view-ruler" aria-hidden="true"></div></header>';
}

add_action('s170_content_imported', static function () {
    $copy = array(
        'doc-thong-ke' => 'Khi nhìn một cột có phần nước cao và dây bên dưới cũng dài, bạn hãy đọc từng phần riêng. Có thể số ấy đã xuất hiện nhiều lần ở đầu khoảng thống kê rồi vắng trong những kỳ gần đây. Muốn kiểm tra, hãy ghi lại ngày đầu của bảng và tìm mã kỳ gần nhất có số bạn đang xem.',
        'so-lieu-theo-tro' => 'Một dòng Keno có nhiều số hơn một dòng Mega, còn ở Max 3D bạn lại gặp các bộ ba chữ số nằm theo từng hàng giải. Trước khi so hai bảng, hãy thử nói rõ mình đang đếm thứ gì trong mỗi kỳ. Cùng một chữ số có thể là một quả bóng hoặc chỉ là một phần của bộ ba.',
        'toan-hoc-phia-sau' => 'Tại sao vạch trung bình trên biểu đồ lại nằm giữa hai số nguyên khi mỗi lượt đều được đếm tròn? Hãy thử lấy tổng số lượt chia cho số cột. Phần dư trong phép chia giải thích vị trí của vạch và cũng giúp bạn hiểu vì sao nhân ngược giá trị đã làm tròn có thể lệch một vài lượt.',
        'hieu-lam-thong-ke' => 'Một cột vừa giảm có thể khiến bạn nghĩ rằng kết quả cũ đã bị sửa. Trước khi kết luận, hãy nhìn ngày đầu trên biểu đồ. Khi một kỳ mới vào bảng, kỳ cũ nhất có thể vừa rời đi. Nếu số bạn đang theo dõi có ở kỳ cũ ấy, số lượt sẽ giảm dù bản ghi ban đầu còn nguyên.',
        'tu-lam-thong-ke' => 'Bạn có thể bắt đầu với một trang tính nhỏ, mỗi dòng ghi một mã kỳ, ngày và các số chính. Để riêng ô đặc biệt ở cuối dòng. Sau khi nhập vài kỳ, hãy cộng số lượt theo hàng rồi theo cột. Nếu hai tổng khác nhau, kiểm tra lại các ô trống và vùng dữ liệu mà công thức đã chọn.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s170_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s170_intro_added', 1);
        }
    }
});

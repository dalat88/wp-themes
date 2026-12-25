<?php
defined('ABSPATH') || exit;

function s121_ui_event(array $e): string
{
    $side = fn (array $t, string $where) => '<span class="s121-tread s121-tread-' . $where . ($t['win'] ? ' s121-tread-up' : '') . '">' . s121_logo($t, 26) . '<span>' . esc_html($t['name']) . '</span></span>';
    $open = in_array($e['state'], array('ns', 'off', 'unk'), true);
    $mid = $open ? '<b>' . esc_html(s121_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' ? s121_time('d/m', $e['ts']) : $e['label']) . '</small>' : '<b>' . esc_html(s121_event_score($e)) . '</b><small>' . esc_html($e['label']) . '</small>';
    return s121_event_open($e, 's121-pair') . $side($e['home'], 'home') . '<span class="s121-pair-mid">' . $mid . '</span>' . $side($e['away'], 'away') . s121_event_close($e);
}

function s121_ui_post(array $p): string
{
    return '<article class="s121-leaf"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s121_time('c', $p['ts'])) . '">' . esc_html(s121_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s121_stairs(array $table, bool $show): string
{
    $rows = $table['items'][0]['rows'];
    $all = count($rows);
    $top = max(1, (int) $rows[0]['pts']);
    $html = '';
    foreach ($rows as $i => $r) {
        $rise = 150 + ($all - $i) * 7 + (int) round(164 * max(0, (int) $r['pts']) / $top) + ($i < 3 ? 14 : 0);
        $inner = s121_logo($r['team'], 34) . '<span class="s121-step-block"><svg class="s121-step-rise" width="1" height="' . $rise . '" aria-hidden="true"></svg><b>' . (int) $r['pts'] . '</b><span class="s121-step-name">' . esc_html($r['team']['name']) . '</span><i>' . (int) $r['rk'] . '</i></span>';
        $class = 's121-step' . ($i < 3 ? ' s121-step-podium' : '') . ($r['zone'][0] !== '' ? ' s121-step-' . $r['zone'][0] : '');
        $words = 'Hạng ' . (int) $r['rk'] . ', ' . $r['team']['name'] . ', ' . (int) $r['pts'] . ' điểm';
        $html .= '<li class="' . $class . '"><svg class="s121-step-fall" width="' . $i * 4 . '" height="1" aria-hidden="true"></svg>' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '" title="' . esc_attr($words) . '" aria-label="' . esc_attr($words) . '">' . $inner . '</a>' : '<span>' . $inner . '</span>') . '</li>';
    }
    $l = $table['league'];
    return '<div class="s121-stair" data-stair-of="' . (int) $l['id'] . '"' . ($show ? '' : ' hidden') . '><ol class="s121-stages">' . $html . '</ol><div class="s121-stair-foot">' . s121_rank_keys($table['items'][0]) . '<a class="s121-section-link" href="' . esc_url(s121_url('standings', array($l['id'], $l['name']))) . '">Bảng số ' . esc_html($l['name'] . ' ' . s121_fb_season_name((int) $l['id'], $table['season'])) . s121_icon('go', 16) . '</a></div></div>';
}

function s121_widest_gap(array $table): string
{
    $rows = $table['items'][0]['rows'];
    $best = 0;
    $at = 0;
    foreach ($rows as $i => $r) {
        $drop = isset($rows[$i + 1]) ? (int) $r['pts'] - (int) $rows[$i + 1]['pts'] : 0;
        if ($drop > $best) {
            $best = $drop;
            $at = $i;
        }
    }
    if (!$best) {
        return '';
    }
    $l = $table['league'];
    return '<li><a href="' . esc_url(s121_url('standings', array($l['id'], $l['name']))) . '"><svg viewBox="0 0 120 64" preserveAspectRatio="xMinYMax meet" aria-hidden="true"><path class="s121-gap-high" d="M0 ' . max(4, 52 - $best * 5) . 'h60V64H0z"/><path class="s121-gap-low" d="M60 52h60v12H60z"/></svg><b>' . $best . ' điểm</b><span>' . esc_html($rows[$at]['team']['name']) . ' (' . (int) $rows[$at]['rk'] . ') trên ' . esc_html($rows[$at + 1]['team']['name']) . ' (' . (int) $rows[$at + 1]['rk'] . ')</span><small>' . esc_html($l['name']) . '</small></a></li>';
}

function s121_podium(array $rows): string
{
    $html = '';
    foreach ($rows as $i => $r) {
        $html .= '<li class="s121-podium-' . ($i + 1) . '">' . s121_logo($r['team'], 52) . '<span>' . ($r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . esc_html($r['team']['name']) . '</a>' : esc_html($r['team']['name'])) . '</span><div><b>' . ($i + 1) . '</b><small>' . (int) $r['pts'] . ' điểm</small></div></li>';
    }
    return '<ol class="s121-podium">' . $html . '</ol>';
}

function s121_group_head(array $group): string
{
    $l = $group['league'];
    $name = $l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . esc_html($l['name']) . '</a>' : esc_html($l['name']);
    return '<header class="s121-assembly-head">' . s121_league_mark($l) . '<h3 class="s121-assembly-name">' . $name . '</h3><span class="s121-assembly-count">' . ($l['country'] !== '' ? esc_html($l['country']) . ', ' : '') . count($group['items']) . ' trận</span></header>';
}

function s121_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s121-document-head"><div class="s121-document-say">' . s121_crumbs() . '<h1 class="s121-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s121-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div><svg class="s121-document-steps" viewBox="0 0 240 120" aria-hidden="true"><path d="M0 120v-18h48V84h48V60h48V36h48V8h48v112z"/><path class="s121-document-gold" d="M192 8h48v8h-48z"/></svg></header>';
}

function s121_rank_table(array $group, int $league, int $max = 0, bool $wide = true): string
{
    $rows = '';
    $top = max(1, (int) ($group['rows'][0]['pts'] ?? 1));
    foreach ($max ? array_slice($group['rows'], 0, $max) : $group['rows'] as $r) {
        $gd = (int) $r['gd'];
        $cell = fn ($v) => '<td class="s121-roomy">' . $v . '</td>';
        $rows .= '<tr' . ($r['zone'][0] !== '' ? ' class="s121-zone-' . $r['zone'][0] . '"' : '') . '><td class="s121-rank-no">' . (int) $r['rk'] . '</td><th scope="row">' . s121_who($r['team'], 26) . '<svg class="s121-rank-tread" width="' . round(100 * max(0, (int) $r['pts']) / $top, 1) . '%" height="4" aria-hidden="true"><rect width="100%" height="4"/></svg></th><td class="s121-rank-points">' . (int) $r['pts'] . '</td><td>' . (int) $r['pl'] . '</td>'
            . ($wide ? $cell((int) $r['w']) . $cell((int) $r['d']) . $cell((int) $r['l']) . $cell((int) $r['gf'] . ':' . (int) $r['ga']) : '')
            . '<td>' . ($gd > 0 ? '+' : '') . $gd . '</td>' . ($wide ? $cell(s121_form_marks($r['form'])) : '') . '</tr>';
    }
    $head = fn (string $short, string $long) => '<th scope="col" class="s121-roomy"><abbr title="' . $long . '">' . $short . '</abbr></th>';
    return '<div class="s121-swipe"><table class="s121-rank">' . (preg_match('/^Bảng /u', $group['name']) ? '<caption>' . esc_html($group['name']) . '</caption>' : '') . '<thead><tr><th scope="col">Bậc</th><th scope="col">Đội</th><th scope="col">Điểm</th><th scope="col">Trận</th>'
        . ($wide ? $head('T', 'Thắng') . $head('H', 'Hoà') . $head('B', 'Thua') . $head('Bàn', 'Bàn thắng và bàn thua') : '') . '<th scope="col"><abbr title="Hiệu số">HS</abbr></th>' . ($wide ? '<th scope="col" class="s121-roomy">5 trận gần nhất</th>' : '') . '</tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

add_action('s121_content_imported', static function () {
    $copy = array(
        'doc-bang' => 'Nếu chỉ có vài giây để nhìn một bảng điểm, bạn sẽ xem cột nào sau tên đội? Khi giải còn nhiều trận đá bù, số trận đã chơi có thể đáng chú ý hơn màu của năm ô phong độ. Đây là nơi tìm hiểu ý nghĩa các cột và cách ghép hai dòng thành một phép so có ích.',
        'tinh-diem' => 'Bắt đầu từ số trận thắng và hòa, bạn có thể tự kiểm tra điểm của một đội trong giải tính ba điểm cho mỗi chiến thắng. Phần dễ nhầm nằm ở những trận chưa chốt hoặc điểm bị điều chỉnh. Hãy giữ riêng kết quả phép tính và số điểm trên bảng của cùng một vòng đấu để tìm đúng phần chênh lệch.',
        'bang-diem' => 'Hai đội có cùng điểm và cùng hiệu số vẫn có thể đứng nối nhau trên bảng. Trước khi so thêm số bàn ghi được, hãy kiểm tra giải ưu tiên tiêu chí nào và thành tích đối đầu đã đủ các lượt hay chưa. Mục này dành cho cách lần theo từng điều kiện khi nhiều đội cùng chạm một mốc điểm.',
        'suat-len-xuong' => 'Một đội vừa nhích lên khỏi nhóm cuối chưa chắc đã tránh được vòng đấu tranh suất ở lại giải. Muốn hiểu ý nghĩa của một đường phân cách trên bảng, cần biết hạng đấu ấy có những suất trực tiếp nào và vị trí nào phải thi đấu thêm. Khi tra lại, nhớ giữ cả tên mùa bên cạnh tên giải.',
        'tinh-huong' => 'Bạn không thấy đội nhà đá tối qua mà sáng nay họ lại tụt hai bậc. Thử nhìn kết quả các đội xếp sau ở lần cập nhật trước, nhất là những đội còn thiếu trận. Đây là nơi đọc về tác động của trận đá sớm, đá muộn và những thay đổi khiến bảng dịch chuyển giữa hai vòng.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s121_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s121_intro_added', 1);
        }
    }
});

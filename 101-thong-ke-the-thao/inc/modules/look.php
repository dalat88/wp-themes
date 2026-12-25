<?php
defined('ABSPATH') || exit;

const S199_REACH = array('football' => 5, 'basketball' => 40, 'volleyball' => 3, 'baseball' => 10, 'hockey' => 6, 'handball' => 20, 'nfl' => 40, 'rugby' => 40, 'afl' => 80, 'esports' => 3);

function s199_lean(float $gap, int $reach): string
{
    $w = round(min(50, 50 * abs($gap) / max(1, $reach)), 2);
    $x = $gap > 0 ? 50 - $w : 50;
    return '<svg class="s199-lean" width="100%" height="100%" aria-hidden="true"><rect class="s199-lean-' . ($gap > 0 ? 'home' : 'away') . '" x="' . $x . '%" y="30%" width="' . $w . '%" height="40%"/></svg>';
}

function s199_ui_event(array $e): string
{
    $open = $e['home']['score'] === '';
    $gap = $open ? 0.0 : (float) $e['home']['score'] - (float) $e['away']['score'];
    $note = $e['state'] === 'live' ? $e['label'] : ($e['state'] === 'ft' ? ($gap === 0.0 ? 'hoà' : 'cách ' . s199_number(abs($gap))) : ($e['state'] === 'ns' ? s199_time('d/m', $e['ts']) : $e['label']));
    $side = fn (array $t, string $at, bool $up) => '<span class="s199-measure-' . $at . ($up ? ' s199-measure-up' : '') . '"><span>' . esc_html($t['name']) . '</span>' . ($open ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    return s199_event_open($e, 's199-measure') . $side($e['home'], 'home', $gap > 0) . '<span class="s199-measure-track">' . ($open ? '<time>' . esc_html(s199_event_hour($e)) . '</time>' : s199_lean($gap, S199_REACH[$e['sport']] ?? 10)) . '</span>' . $side($e['away'], 'away', $gap < 0) . '<small>' . esc_html($note) . '</small>' . s199_event_close($e);
}

function s199_ui_post(array $p): string
{
    return '<article class="s199-notch"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s199_time('c', $p['ts'])) . '">' . esc_html(s199_time('d.m', $p['ts'])) . '</time><span><strong>' . esc_html($p['title']) . '</strong><small>' . esc_html($p['cat']) . '</small></span></a></article>';
}

function s199_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s199-document-head">' . s199_crumbs() . '<h1 class="s199-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s199-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s199_done(array $events): array
{
    $sets = array();
    foreach (s199_event_pick($events, 'ft') as $e) {
        if ($e['home']['score'] !== '') {
            $sets[$e['sport']][] = $e;
        }
    }
    uasort($sets, fn ($a, $b) => count($b) <=> count($a));
    return $sets;
}

function s199_balance(array $sets): string
{
    $html = '';
    foreach ($sets as $sport => $items) {
        $n = count($items);
        $home = 100 * count(array_filter($items, fn ($e) => (float) $e['home']['score'] > (float) $e['away']['score'])) / $n;
        $away = 100 * count(array_filter($items, fn ($e) => (float) $e['home']['score'] < (float) $e['away']['score'])) / $n;
        $html .= '<li><h3>' . esc_html(S199_SPORTS[$sport][0]) . '<small>' . $n . ' trận</small></h3><b>' . round($home) . '%</b><svg width="100%" height="34" aria-hidden="true"><rect class="s199-lean-home" x="' . round(50 - $home / 2, 2) . '%" y="7" width="' . round($home / 2, 2) . '%" height="20"/><rect class="s199-lean-away" x="50%" y="7" width="' . round($away / 2, 2) . '%" height="20"/></svg><b>' . round($away) . '%</b></li>';
    }
    return '<div class="s199-balance"><p class="s199-balance-head"><span>Chủ nhà thắng</span><span>Khách thắng</span></p><ol>' . $html . '</ol><p class="s199-balance-axis" aria-hidden="true"><i>100</i><i>50</i><i>0</i><i>50</i><i>100</i></p></div>';
}

function s199_lengths(array $leagues, string $unit, string $key = 'points'): string
{
    $avg = array_map(fn ($l) => $l[$key] / $l['done'], $leagues);
    $top = max($avg);
    $step = 10 ** floor(log10(max(0.1, $top)));
    $max = ceil($top / $step) * $step;
    $html = '';
    foreach ($leagues as $i => $l) {
        $html .= '<li><span><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html(trim($l['league']['country'] . ', ' . $l['done'] . ' trận', ', ')) . '</small></span><svg width="100%" height="30" aria-hidden="true"><rect x="0" y="9" width="' . round(100 * $avg[$i] / $max, 2) . '%" height="12"/></svg><strong>' . s199_number($avg[$i], 1) . '</strong></li>';
    }
    return '<div class="s199-lengths"><ol>' . $html . '</ol><p aria-hidden="true"><i>0</i><i>' . s199_number($max / 2, $max < 4 ? 1 : 0) . '</i><i>' . s199_number($max) . ' ' . esc_html($unit) . '</i></p></div>';
}

function s199_sport_leagues_done(array $events): array
{
    $sets = array();
    foreach (s199_sp_leagues($events) as $l) {
        if ($l['done'] > 0) {
            $sets[$l['sport']][] = $l;
        }
    }
    foreach ($sets as $sport => $list) {
        usort($list, fn ($a, $b) => $b['done'] <=> $a['done']);
        $sets[$sport] = $list;
    }
    uasort($sets, fn ($a, $b) => array_sum(array_column($b, 'done')) <=> array_sum(array_column($a, 'done')));
    return $sets;
}

function s199_sport_league_table(array $events): string
{
    $html = '';
    foreach (s199_sport_leagues_done($events) as $sport => $leagues) {
        [$name, $unit] = S199_SPORTS[$sport];
        $rows = array_map(fn ($l) => array('<span class="s199-rateone-name"><b>' . esc_html($l['league']['name']) . '</b><small>' . esc_html($l['league']['country']) . '</small></span>', (string) $l['done'], s199_number($l['points'] / $l['done'], 1), s199_number($l['margin'] / $l['done'], 1), round(100 * $l['home'] / $l['done']) . '%'), $leagues);
        $html .= '<details class="s199-sport"' . ($html === '' ? ' open' : '') . '><summary><h3 class="s199-sport-name">' . esc_html($name) . '</h3><span>' . count($leagues) . ' giải</span></summary><p class="s199-sport-say">Tổng ' . esc_html($unit) . ' trung bình mỗi trận, tám giải đấu nhiều nhất.</p>' . s199_lengths(array_slice($leagues, 0, 8), $unit) . s199_table(array('Giải', 'Đã xong', 'Tổng ' . $unit, 'Cách biệt', 'Chủ nhà thắng'), $rows) . '</details>';
    }
    return $html;
}

function s199_sport_box(string $key, string $name, array $items, bool $open): string
{
    return '<details class="s199-sport" data-sport="' . esc_attr($key) . '"' . ($open ? ' open' : '') . '><summary><h2 class="s199-sport-name">' . esc_html($name) . '</h2><span>' . count($items) . ' trận, vạch cuối thước là ' . (S199_REACH[$items[0]['sport']] ?? 10) . ' ' . esc_html(S199_SPORTS[$key][1] ?? 'ván') . '</span></summary><div class="s199-sport-in">' . s199_groups($items) . '</div></details>';
}

function s199_sport_groups(array $events): string
{
    $html = '';
    foreach (S199_SITE['sports'] as $sport) {
        $items = array_values(array_filter($events, fn ($e) => $e['sport'] === $sport));
        $html .= $items ? s199_sport_box($sport, S199_SPORTS[$sport][0], $items, $html === '') : '';
    }
    return $html;
}

function s199_game_groups(array $events): string
{
    $html = '';
    foreach (array_count_values(array_column($events, 'game')) as $game => $n) {
        $html .= s199_sport_box((string) $game, S199_GAMES[$game][2] ?? 'Game khác', array_values(array_filter($events, fn ($e) => $e['game'] === $game)), $html === '');
    }
    return $html;
}

add_action('s199_content_imported', static function () {
    $copy = array(
        'hieu-con-so' => 'Bạn thấy hai đội có cùng cách biệt cuối trận nhưng tổng điểm lại khác xa nhau? Hãy viết hai tỷ số thành hai hàng, cộng từng hàng rồi lấy số lớn trừ số nhỏ. Cặp phép tính này giúp bạn nhận ra khi nào mình đang đọc khả năng ghi điểm của cả hai bên và khi nào mình đang đo khoảng cách.',
        'chi-so-tung-mon' => 'Một đội thắng ba ván trong một cuộc đấu và một đội thắng ba trận liên tiếp có thể cùng được ghi số 3. Tên cột và tên môn giúp bạn hiểu ba đơn vị đó là gì. Khi chuyển từ bóng chuyền sang bóng rổ, hãy đọc lại chú thích trước khi so chiều dài các thanh trên màn hình.',
        'so-sanh-cong-bang' => 'Hai giải có thể cùng trải qua một cuối tuần nhưng số trận hoàn tất rất khác nhau. Nếu bạn muốn biết một trận trung bình có bao nhiêu điểm, hãy đếm mỗi trận một lần. Nếu bạn muốn mỗi giải có tiếng nói ngang nhau trong kết quả chung, phép tính cần bắt đầu từ mức trung bình của từng giải.',
        'bang-va-bieu-do' => 'Khi nhìn một thanh gần đầy, bạn hãy tìm con số ở vạch cuối. Có thước dùng phần trăm, có thước dùng điểm hoặc bàn. Hãy thử che phần hình rồi đọc riêng các nhãn. Nếu bạn vẫn biết mình đang so hai đội, hai giải hay hai môn, bạn đã có đủ bối cảnh để đọc tiếp phần hình.',
        'mo-hinh-va-xep-hang' => 'Trước khi hỏi vì sao đội thắng nhiều lại đứng thấp hơn, hãy tìm tiêu chí dùng để xếp thứ tự. Số trận thắng, tỷ lệ thắng và điểm tích lũy có thể cho ba thứ tự khác nhau khi các đội chưa thi đấu đủ lượt. Bạn có thể thử đổi tiêu chí trên cùng một nhóm kết quả để thấy đội nào đổi hạng.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s199_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s199_intro_added', 1);
        }
    }
});

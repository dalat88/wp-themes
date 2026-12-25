<?php
defined('ABSPATH') || exit;

const S178_LEAD = array(22, 11, 31, 25, 49, 6, 9);

function s178_event_groups(array $events): array
{
    $groups = array();
    foreach ($events as $e) {
        $key = $e['league']['id'];
        $groups[$key] ??= array('league' => $e['league'], 'items' => array());
        $groups[$key]['items'][] = $e;
    }
    $order = array_flip(S178_LEAD);
    uasort($groups, fn ($a, $b) => ($order[$a['league']['id']] ?? 99) <=> ($order[$b['league']['id']] ?? 99));
    return array_values($groups);
}

function s178_innings(array $e): array
{
    $cols = array();
    foreach ($e['parts'] as $i => [$a, $b]) {
        if ($i < 9) {
            $cols[(string) ($i + 1)] = array($a, $b);
        } elseif ((int) $a + (int) $b > 0) {
            $cols['HP'] = array($a, $b);
        }
    }
    for ($i = count($cols) + 1; $cols && $i < 10; $i++) {
        $cols[(string) $i] = array('', '');
    }
    return $cols;
}

function s178_ui_event(array $e): string
{
    $cols = s178_innings($e);
    $when = $e['state'] === 'ns' ? s178_time('H:i', $e['ts']) : ($e['state'] === 'ft' ? 'Hết trận' : $e['label']);
    $head = '<span class="s178-crate-head"><span>' . esc_html($when . ', ' . s178_time('d/m', $e['ts'])) . '</span>';
    foreach (array_keys($cols) as $name) {
        $head .= '<i>' . esc_html((string) $name) . '</i>';
    }
    $head .= ($e['home']['score'] === '' ? '' : '<b>Điểm</b>') . '</span>';
    $row = function (array $t, int $at) use ($cols): string {
        $html = '<span class="s178-crate-row' . ($t['win'] ? ' s178-crate-won' : '') . '"><span>' . esc_html($t['name']) . '</span>';
        foreach ($cols as $runs) {
            $value = (string) $runs[$at];
            $html .= '<i' . ((int) $value > 0 ? ' class="s178-crate-run"' : '') . '>' . esc_html($value) . '</i>';
        }
        return $html . ($t['score'] === '' ? '' : '<b>' . esc_html((string) $t['score']) . '</b>') . '</span>';
    };
    return s178_event_open($e, 's178-crate' . (isset($cols['HP']) ? ' s178-crate-extra' : '') . ($cols ? '' : ' s178-crate-bare')) . $head . $row($e['away'], 1) . $row($e['home'], 0) . s178_event_close($e);
}

function s178_card_art(string $cat, int $id): string
{
    $at = array_search($cat, array_column(s178_post_cats(), 'name'), true);
    $art = array(
        '<circle class="s178-sketch-skin" cx="150" cy="92" r="66"/><path class="s178-sketch-thread" d="M108 42c32 28 32 72 0 100M192 42c-32 28-32 72 0 100"/><path class="s178-sketch-knot" d="M112 60l18-8M122 78l17-5M125 96l17 2M120 114l16 8M188 60l-18-8M178 78l-17-5M175 96l-17 2M180 114l-16 8"/>',
        '<path class="s178-sketch-dirt" d="M150 18l78 74-78 74-78-74z"/><path class="s178-sketch-turf" d="M150 52l42 40-42 40-42-40z"/><path class="s178-sketch-skin" d="M150 12l13 12-13 12-13-12zM228 80l13 12-13 12-13-12zM72 80l13 12-13 12-13-12zM140 150h20v12l-10 10-10-10z"/><path class="s178-sketch-knot" d="M170 156l46-44m-14 0h14v14"/>',
        '<path class="s178-sketch-thread" d="M22 40C110 18 168 40 214 126"/><path class="s178-sketch-faint" d="M22 40C92 22 130 28 158 52M22 40C70 20 96 24 112 30"/><circle class="s178-sketch-skin" cx="222" cy="134" r="24"/><path class="s178-sketch-thread" d="M209 117c10 10 10 24 0 34M235 117c-10 10-10 24 0 34"/><path class="s178-sketch-faint" d="M250 74v84h-52V74z"/>',
        '<rect class="s178-sketch-board" x="36" y="44" width="228" height="96"/><path class="s178-sketch-faint" d="M36 76h228M36 108h228M112 44v96M142 44v96M172 44v96M202 44v96M232 44v96"/><path class="s178-sketch-flag" d="M50 92h46M50 124h34"/><text x="127" y="100">0</text><text x="157" y="100">2</text><text x="187" y="100">1</text><text x="217" y="100">0</text><text x="248" y="100">3</text><text x="127" y="132">1</text><text x="157" y="132">0</text><text x="187" y="132">0</text><text x="217" y="132">4</text><text x="248" y="132">5</text>',
        '<path class="s178-sketch-turf" d="M40 34l214 46L40 132z"/><path class="s178-sketch-thread" d="M40 18v148"/><circle class="s178-sketch-skin" cx="92" cy="82" r="24"/><path class="s178-sketch-knot" d="M80 64c9 10 9 26 0 36M104 64c-9 10-9 26 0 36"/>',
    );
    return '<svg class="s178-sketch s178-sketch-' . (int) $at . ($id % 2 ? ' s178-sketch-alt' : '') . '" viewBox="0 0 300 184" aria-hidden="true">' . $art[(int) $at % 5] . '</svg>';
}

function s178_ui_post(array $p): string
{
    return '<article class="s178-trade"><a href="' . esc_url($p['url']) . '">' . s178_card_art($p['cat'], (int) $p['id']) . '<h3>' . esc_html($p['title']) . '</h3><p><span>' . esc_html($p['cat']) . '</span><time datetime="' . esc_attr(s178_time('c', $p['ts'])) . '">' . esc_html(s178_time('d/m/Y', $p['ts'])) . '</time></p></a></article>';
}

function s178_seam(string $class): string
{
    $html = '';
    for ($i = 0; $i < 30; $i++) {
        $x = 20 + $i * 40;
        $y = round(70 - 60 * sin(M_PI * $x / 1200), 1);
        $html .= 'M' . ($x - 9) . ' ' . ($y - 11) . 'L' . $x . ' ' . $y . 'L' . ($x + 9) . ' ' . ($y - 11);
    }
    return '<svg class="s178-seam ' . $class . '" viewBox="0 0 1200 76" aria-hidden="true"><path d="M0 70Q600 -50 1200 70"/><path d="' . $html . '"/></svg>';
}

function s178_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s178-folio-head s178-plate">' . s178_crumbs() . '<h1 class="s178-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s178-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . s178_seam('s178-seam-head') . '</header>';
}

function s178_run_chart(array $done): array
{
    $sum = array_fill(1, 9, 0);
    $games = 0;
    foreach ($done as $e) {
        if (count($e['parts']) < 9) {
            continue;
        }
        $games++;
        foreach (array_slice($e['parts'], 0, 9) as $i => [$a, $b]) {
            $sum[$i + 1] += (int) $a + (int) $b;
        }
    }
    if (!$games || !max($sum)) {
        return array('games' => 0, 'html' => '', 'top' => 0, 'runs' => 0);
    }
    $html = '';
    foreach ($sum as $i => $n) {
        $x = ($i - 1) * 100 + 50;
        $balls = '';
        for ($k = 0; $k < $n && $k < 30; $k++) {
            $balls .= '<circle cx="' . ($x - 26 + 26 * ($k % 3)) . '" cy="' . (290 - 26 * intdiv($k, 3)) . '" r="11"/>';
        }
        $y = 290 - 26 * max(0, intdiv(min($n, 30) - 1, 3)) - 24;
        $html .= '<g' . ($n === max($sum) ? ' class="s178-runs-top"' : '') . '>' . $balls . '<text x="' . $x . '" y="' . $y . '">' . $n . '</text></g><text class="s178-runs-name" x="' . $x . '" y="340">' . $i . '</text>';
    }
    $top = (int) array_search(max($sum), $sum, true);
    return array('games' => $games, 'top' => $top, 'runs' => $sum[$top], 'html' => '<svg class="s178-runs" viewBox="0 0 900 356" role="img" aria-label="' . esc_attr('Điểm ghi được theo hiệp: ' . implode(', ', array_map(fn ($i, $n) => 'hiệp ' . $i . ' ' . $n, array_keys($sum), $sum))) . '"><path d="M0 308h900"/>' . $html . '</svg>');
}

function s178_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s178_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $list = '<div class="s178-family-list">' . implode('', array_map('s178_ui_event', $group['items'])) . '</div>';
        $html .= $i < 8
            ? '<section class="s178-family" data-group>' . s178_group_head($group) . $list . '</section>'
            : '<details class="s178-fold" data-group><summary><b>' . esc_html($group['league']['name']) . '</b><span>' . esc_html($group['league']['country']) . '</span><i>' . count($group['items']) . ' trận</i></summary>' . $list . '</details>';
    }
    return $html;
}

add_action('s178_content_imported', static function () {
    $copy = array(
        'nhap-mon-bong-chay' => 'Khi mới xem bóng chày, bạn có thể bắt đầu bằng việc tìm đội nào đang cầm gậy và đội nào đang đứng trên sân phòng thủ. Sau đó hãy nhìn số hiệp trên màn hình. Hai chi tiết này giúp bạn theo kịp một trận đang phát dở trước khi tìm hiểu từng ký hiệu cạnh tên người đánh.',
        'tinh-huong-tran-dau' => 'Một cú đánh có thể đưa người đang đứng trên gôn về ghi điểm trong khi chính người đánh còn ở lại trên sân. Muốn hiểu pha vừa rồi, hãy nhớ những gôn đã có người trước cú ném và nhìn lại sau khi bóng dừng. Nếu chỉ còn bảng điểm, bạn có thể xác định hiệp cần tìm trong đoạn phim.',
        'vi-tri-va-cu-nem' => 'Người ném ở giữa sân và người bắt phía sau tay đánh cùng tham gia vào từng cú ném. Khi xem lại một pha bóng, hãy thử nhìn vị trí găng của người bắt trước lúc bóng rời tay người ném. Góc máy từ phía sau gò ném giúp bạn theo dõi đường bóng đến gần người đánh trong mỗi lượt.',
        'doc-so-lieu-bong-chay' => 'Để kiểm tra một đội đã dẫn bao lâu, hãy cộng dần các cột của từng đội đến hết mỗi hiệp, rồi so hai tổng. Nếu bạn lấy số lớn nhất trong một ô, bạn chỉ tìm được hiệp ghi nhiều điểm nhất của đội đó. Kết quả sau từng hiệp còn phụ thuộc vào số điểm đã tích lũy trước đó.',
        'giai-bong-chay' => 'Tên giải viết tắt trên bảng thường đi cạnh quốc gia tổ chức. Chẳng hạn, bạn có thể tìm LMP ở dòng Mexico và LPB ở dòng Colombia. Khi hai giải cùng có trận trong một ngày, hãy giữ tên giải bên cạnh tên đội để lần sau tra đúng lịch và so số trận đã kết thúc của từng bên.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s178_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s178_intro_added', 1);
        }
    }
});

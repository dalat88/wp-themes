<?php
defined('ABSPATH') || exit;

function s139_ui_event(array $e): string
{
    $open = s139_event_score($e, '') === '';
    $day = s139_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/y' : 'd/m', $e['ts']);
    $side = fn (array $t) => '<span class="s139-slab-team' . ($t['win'] ? ' s139-slab-won' : '') . '"><b>' . ($open ? '' : esc_html((string) $t['score'])) . '</b>' . s139_logo($t, 22) . '<span class="s139-slab-name">' . esc_html($t['name']) . '</span></span>';
    return s139_event_open($e, 's139-slab')
        . '<span class="s139-slab-when"><b>' . esc_html(s139_time('H:i', $e['ts'])) . '</b><small>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? $day : $e['label']) . '</small></span>'
        . '<span class="s139-slab-teams">' . $side($e['home']) . $side($e['away']) . '</span>'
        . s139_event_close($e);
}

function s139_ui_post(array $p): string
{
    return '<article class="s139-starter"><a href="' . esc_url($p['url']) . '"><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s139_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s139-folio-head"><div class="s139-folio-box"></div><div class="s139-folio-words">' . s139_crumbs() . '<h1 class="s139-folio-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s139-folio-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s139_rows_of(?array $set): array
{
    if (!$set || count($set['xi']) !== 11) {
        return array();
    }
    $rows = array();
    foreach ($set['xi'] as $r) {
        if (preg_match('/^(\d+):(\d+)$/', (string) ($r['grid'] ?? ''), $at)) {
            $rows[(int) $at[1]][(int) $at[2]] = $r;
        }
    }
    if (array_sum(array_map('count', $rows)) === 11 && count($rows) > 2) {
        ksort($rows);
        return array_map(function ($row) {
            ksort($row);
            return array_values($row);
        }, array_values($rows));
    }
    $shape = array_map('intval', explode('-', $set['shape']));
    if (array_sum($shape) !== 10) {
        return array();
    }
    $rows = array();
    $from = 0;
    foreach (array_merge(array(1), $shape) as $n) {
        $rows[] = array_slice($set['xi'], $from, $n);
        $from += $n;
    }
    return $rows;
}

function s139_half(array $rows, string $side, string $name): string
{
    $html = '';
    foreach ($rows ?: array(1, 4, 3, 3) as $row) {
        $html .= '<ul>';
        foreach (is_array($row) ? $row : array_fill(0, $row, null) as $r) {
            $words = $r ? explode(' ', trim((string) $r['name'])) : array();
            $html .= $r ? '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i><span>' . esc_html((string) end($words)) . '</span></li>' : '<li class="s139-spot-open"><i></i></li>';
        }
        $html .= '</ul>';
    }
    return '<div class="s139-half s139-half-' . $side . '"' . ($rows ? ' role="group" aria-label="' . esc_attr('Đội hình ' . $name) . '"' : ' aria-hidden="true"') . '>' . $html . '</div>';
}

function s139_grass(?array $m): string
{
    $sets = array();
    foreach (array('home', 'away') as $side) {
        $sets[$side] = $m ? s139_rows_of($m['lineups'][$side] ?? null) : array();
    }
    return '<div class="s139-grass"><span class="s139-grass-mid"></span><span class="s139-grass-box"></span><span class="s139-grass-box s139-grass-far"></span>'
        . s139_half($sets['home'], 'home', $m['event']['home']['name'] ?? '') . s139_half($sets['away'], 'away', $m['event']['away']['name'] ?? '') . '</div>';
}

function s139_dugout(array $m): string
{
    $html = '';
    foreach (array('home', 'away') as $side) {
        $set = $m['lineups'][$side] ?? null;
        if (!$set) {
            continue;
        }
        $subs = '';
        foreach ($set['subs'] as $r) {
            $subs .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) $r['name']) . '</li>';
        }
        $html .= '<div class="s139-dugout-side s139-dugout-' . $side . '"><h3>' . s139_logo($m['event'][$side], 28) . esc_html($m['event'][$side]['name']) . ' <b>' . esc_html($set['shape']) . '</b></h3>' . ($set['coach'] !== '' ? '<p>Huấn luyện viên: ' . esc_html($set['coach']) . '</p>' : '') . ($subs !== '' ? '<ul>' . $subs . '</ul>' : '<p>Nguồn chưa gửi danh sách dự bị.</p>') . '</div>';
    }
    return $html === '' ? '' : '<div class="s139-dugout">' . $html . '</div>';
}

function s139_match_lineups(array $m): string
{
    $home = $m['lineups']['home'] ?? null;
    $away = $m['lineups']['away'] ?? null;
    if (empty($home['xi']) && empty($away['xi'])) {
        return '';
    }
    $html = '';
    if (s139_rows_of($home) && s139_rows_of($away)) {
        $html = s139_grass($m);
    } else {
        foreach (array('home' => $home, 'away' => $away) as $side => $set) {
            $names = '';
            foreach ($set['xi'] ?? array() as $r) {
                $names .= '<li><i>' . esc_html((string) ($r['num'] ?? '')) . '</i>' . esc_html((string) $r['name']) . '</li>';
            }
            $html .= $names === '' ? '' : '<div class="s139-eleven"><h3>' . esc_html($m['event'][$side]['name']) . ' đá chính</h3><ol>' . $names . '</ol></div>';
        }
        $html = '<div class="s139-elevens">' . $html . '</div>';
    }
    return $html . s139_dugout($m);
}

function s139_sheet_out(): ?array
{
    $soon = array_slice(array_filter(s139_fb_hot(80)['items'], fn ($e) => $e['state'] === 'ns' && $e['ts'] < time() + 75 * MINUTE_IN_SECONDS), 0, 4);
    $past = s139_event_pick(s139_fb_day(s139_day(-1))['items'], 'ft');
    usort($past, fn ($a, $b) => $b['hot'] <=> $a['hot']);
    $read = fn (array $set) => array_map(fn ($e) => s139_fb_match((int) $e['league']['id'], (int) $e['id']), $set);
    foreach (array(fn () => $read($soon), fn () => s139_focus(8, 'now')['items'], fn () => $read(array_slice($past, 0, 4))) as $step) {
        foreach ($step() as $m) {
            if ($m['event'] && s139_rows_of($m['lineups']['home'] ?? null) && s139_rows_of($m['lineups']['away'] ?? null)) {
                return $m;
            }
        }
    }
    return null;
}

add_action('s139_content_imported', static function () {
    $copy = array(
        'danh-sach-dang-ky' => 'Danh sách của cả mùa thường dài hơn danh sách mà bạn đang xem ở một trận. Nếu muốn kiểm tra một lần được gọi lên đội một, hãy tìm tên cầu thủ ở cả phần xuất phát và dự bị của ngày hôm ấy. Ghi riêng lần đầu anh có tên và lần đầu anh thực sự được vào sân.',
        'doc-so-do-ra-san' => 'Một cách tập đọc sơ đồ là che hàng công rồi thử tìm hai cầu thủ đứng rộng nhất ở hàng thủ. Sau đó nhìn lên xem trước mặt họ còn ai ở sát biên hay không. Khi so hai đội, hãy xác định hướng tấn công của từng bên trước để khỏi gọi nhầm cánh trái của đội này thành cánh phải của đội kia.',
        'doi-hinh-du-kien' => 'Khi phác đội hình cho trận tới, hãy ghi lý do bạn chọn từng người ở những vị trí còn phân vân. Đến lúc có danh sách xuất phát, đối chiếu từng tên và xem điều gì trong dự kiến đã thay đổi. Một cầu thủ vẫn đá chính nhưng được xếp ở hàng khác cũng là chi tiết đáng ghi lại.',
        'thay-nguoi' => 'Một lượt thay hai người có thể khiến cả ba vị trí đổi chủ nếu một cầu thủ trên sân được kéo vào giữa. Để theo dõi, hãy ghi trước hai tên rời sân rồi tìm hai người vừa xuất hiện. Khi bóng được đưa vào cuộc, nhìn thêm những đồng đội ở sát họ để nhận ra cách bố trí mới.',
        'doc-y-do' => 'Có thêm một trung vệ trên sân chưa đủ để kết luận đội quyết định lùi sâu. Hãy quan sát vị trí hai cầu thủ biên lúc đội giành lại bóng và khoảng cách giữa hàng thủ với tuyến giữa. Việc những vị trí ấy cùng dâng lên hay ở lại sẽ giúp bạn đặt câu hỏi cụ thể hơn về thay đổi vừa diễn ra.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s139_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s139_intro_added', 1);
        }
    }
});

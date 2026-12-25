<?php
defined('ABSPATH') || exit;

const S195_LANDS_OF = array('England' => 'Anh', 'Spain' => 'Tây Ban Nha', 'Italy' => 'Ý', 'Germany' => 'Đức', 'France' => 'Pháp', 'Norway' => 'Na Uy', 'Sweden' => 'Thuỵ Điển', 'Denmark' => 'Đan Mạch', 'Netherlands' => 'Hà Lan', 'Belgium' => 'Bỉ', 'Poland' => 'Ba Lan', 'Portugal' => 'Bồ Đào Nha', 'Croatia' => 'Croatia', 'Austria' => 'Áo', 'Switzerland' => 'Thuỵ Sĩ', 'Scotland' => 'Scotland', 'Türkiye' => 'Thổ Nhĩ Kỳ', 'Ivory Coast' => 'Bờ Biển Ngà', 'Côte d\'Ivoire' => 'Bờ Biển Ngà', 'Cameroon' => 'Cameroon', 'Morocco' => 'Ma Rốc', 'Egypt' => 'Ai Cập', 'Japan' => 'Nhật Bản', 'Korea Republic' => 'Hàn Quốc', 'USA' => 'Mỹ', 'Vietnam' => 'Việt Nam', 'Czech Republic' => 'Séc', 'Czechia' => 'Séc');

function s195_ui_event(array $e): string
{
    $cell = fn (string $label, string $html, string $class) => '<span class="s195-minute-cell s195-minute-' . $class . '"><small>' . $label . '</small>' . $html . '</span>';
    $open = $e['home']['score'] === '';
    $team = fn (array $t) => '<b' . ($t['win'] ? ' class="s195-minute-won"' : '') . '>' . s195_logo($t, 20) . '<span>' . esc_html($t['name']) . '</span></b>';
    return s195_event_open($e, 's195-minute')
        . $cell('Giờ', '<b>' . esc_html(s195_time('H:i', $e['ts'])) . '</b><i>' . esc_html(s195_time($e['ts'] < time() - 200 * DAY_IN_SECONDS ? 'd/m/Y' : 'd/m', $e['ts'])) . '</i>', 'when')
        . $cell('Đội nhà', $team($e['home']), 'home')
        . $cell('Tỷ số', '<b>' . esc_html($open ? '–' : $e['home']['score'] . ' – ' . $e['away']['score']) . '</b>', 'score')
        . $cell('Đội khách', $team($e['away']), 'away')
        . $cell('Tình trạng', '<i>' . esc_html($e['state'] === 'ns' ? 'Chưa đá' : $e['label']) . '</i>', 'state')
        . s195_event_close($e);
}

function s195_ui_post(array $p): string
{
    return '<article class="s195-memo"><a href="' . esc_url($p['url']) . '"><span class="s195-memo-kind">Về việc: ' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time class="s195-chop" datetime="' . esc_attr(s195_time('c', $p['ts'])) . '">' . esc_html(s195_time('d.m.Y', $p['ts'])) . '</time></a></article>';
}

function s195_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s195-sheetpage-head"><div class="s195-sheetpage-form">' . s195_crumbs() . '<h1 class="s195-sheetpage-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s195-sheetpage-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s195_clip(): string
{
    return '<svg class="s195-clip" viewBox="0 0 28 74" width="28" height="74" aria-hidden="true"><path d="M7 20v36a7 7 0 0 0 14 0V14a10 10 0 0 0-20 0v44"/></svg>';
}

function s195_portrait(array $p, int $size): string
{
    return '<span class="s195-portrait" data-mono="' . esc_attr(s195_initials((string) $p['name'])) . '">' . ($p['photo'] !== '' ? '<img src="' . esc_url($p['photo']) . '" alt="' . esc_attr('Ảnh ' . $p['name']) . '" width="' . $size . '" height="' . $size . '" decoding="async">' : '') . '</span>';
}

function s195_rate(array $p, string $key): float
{
    return (int) $p['mins'] > 0 ? 90 * (int) $p[$key] / (int) $p['mins'] : 0.0;
}

function s195_gauge(string $name, string $value, float $part): string
{
    return '<div class="s195-gauge"><span>' . esc_html($name) . '</span><b>' . esc_html($value) . '</b><meter min="0" max="100" value="' . round(max(0, min(100, $part)), 1) . '">' . esc_html($value) . '</meter></div>';
}

function s195_dossier(array $list): string
{
    $p = $list['items'][0];
    $max = fn (callable $fn) => max(0.001, max(array_map($fn, $list['items'])));
    $goals = $max(fn ($x) => (int) $x['goals']);
    $helps = $max(fn ($x) => (int) $x['assists']);
    $rate = $max(fn ($x) => s195_rate($x, 'goals'));
    $mins = $max(fn ($x) => (int) $x['mins']);
    $full = trim($p['first'] . ' ' . $p['last']) ?: $p['name'];
    $facts = array('Đội bóng' => $p['club']['name'], 'Quốc tịch' => S195_LANDS_OF[$p['nation']] ?? $p['nation'], 'Số trận' => $p['apps'], 'Số phút' => s195_number($p['mins']), 'Phút mỗi trận' => s195_number((int) $p['mins'] / max(1, (int) $p['apps'])), 'Phút mỗi bàn' => s195_number((int) $p['mins'] / max(1, (int) $p['goals'])));
    $html = '';
    foreach (array_filter($facts, fn ($v) => (string) $v !== '' && (string) $v !== '0') as $name => $value) {
        $html .= '<div><dt>' . esc_html($name) . '</dt><dd>' . esc_html((string) $value) . '</dd></div>';
    }
    return '<article class="s195-dossier"><div class="s195-dossier-photo">' . s195_clip() . s195_portrait($p, 200) . '</div>'
        . '<div class="s195-dossier-name"><p>' . esc_html($full) . '</p><h2>' . esc_html($p['name']) . '</h2></div>'
        . '<p class="s195-stamp-red"><b>Dẫn đầu ghi bàn</b><span>' . esc_html($list['league']['name'] . ' ' . s195_fb_season_name((int) $list['league']['id'], $list['season'])) . '</span></p>'
        . '<dl class="s195-dossier-facts">' . $html . '</dl>'
        . '<div class="s195-dossier-bars">' . s195_gauge('Bàn thắng', (string) (int) $p['goals'], 100 * (int) $p['goals'] / $goals) . s195_gauge('Kiến tạo', (string) (int) $p['assists'], 100 * (int) $p['assists'] / $helps) . s195_gauge('Bàn trên 90 phút', s195_number(s195_rate($p, 'goals'), 2), 100 * s195_rate($p, 'goals') / $rate) . s195_gauge('Thời gian trên sân', s195_number($p['mins']) . ' phút', 100 * (int) $p['mins'] / $mins) . '<p>Vạch đầy ứng với người cao nhất trong ' . count($list['items']) . ' cầu thủ ghi bàn của giải.</p></div></article>';
}

function s195_files(array $items): string
{
    $html = '';
    foreach ($items as $i => $p) {
        $body = '<i>' . ($i + 2) . '</i>' . s195_portrait($p, 44) . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span><strong>' . (int) $p['goals'] . '<small> bàn</small></strong>';
        $html .= '<li>' . ($p['club']['url'] !== '' ? '<a href="' . esc_url($p['club']['url']) . '">' . $body . '</a>' : '<span>' . $body . '</span>') . '</li>';
    }
    return '<ol class="s195-files">' . $html . '</ol>';
}

function s195_badge_card(int $league): string
{
    $list = s195_fb_scorers($league);
    $p = $list['items'][0] ?? null;
    if (!$p) {
        return '';
    }
    return '<article class="s195-pass"><a href="' . esc_url(s195_url('scorers', array($league, $list['league']['name']))) . '">' . s195_clip() . s195_portrait($p, 130) . '<p>' . esc_html($list['league']['name']) . '</p><h3>' . esc_html($p['name']) . '</h3><small>' . esc_html($p['club']['name']) . '</small><dl><div><dt>Bàn</dt><dd>' . (int) $p['goals'] . '</dd></div><div><dt>Kiến tạo</dt><dd>' . (int) $p['assists'] . '</dd></div><div><dt>Trận</dt><dd>' . (int) $p['apps'] . '</dd></div></dl></a></article>';
}

function s195_scorer_table(array $items, int $max = 0): string
{
    $rows = '';
    $top = $items ? max(1, (int) $items[0]['goals']) : 1;
    foreach ($max ? array_slice($items, 0, $max) : $items as $i => $p) {
        $pips = '';
        for ($k = 0; $k < min(30, $top); $k++) {
            $pips .= '<rect x="' . $k * 12 . '" y="0" width="9" height="16"' . ($k < (int) $p['goals'] ? ' class="s195-pip-on"' : '') . '/>';
        }
        $rows .= '<tr><td>' . ($i + 1) . '</td><th scope="row"><span class="s195-footballer">' . s195_portrait($p, 40) . '<span><b>' . esc_html($p['name']) . '</b><small>' . esc_html($p['club']['name']) . '</small></span></span></th><td class="s195-pips-cell"><svg class="s195-pips" viewBox="0 0 ' . 12 * min(30, $top) . ' 16" width="' . 12 * min(30, $top) . '" height="16" aria-hidden="true">' . $pips . '</svg></td><td><b>' . (int) $p['goals'] . '</b></td><td>' . (int) $p['assists'] . '</td><td>' . (int) $p['apps'] . '</td><td>' . ((int) $p['goals'] ? s195_number((int) $p['mins'] / (int) $p['goals']) : '–') . '</td></tr>';
    }
    return '<div class="s195-scroller"><table class="s195-table s195-roll"><thead><tr><th scope="col">Số</th><th scope="col">Cầu thủ</th><th scope="col" class="s195-pips-cell">Mỗi ô một bàn</th><th scope="col">Bàn</th><th scope="col">Kiến tạo</th><th scope="col">Trận</th><th scope="col">Phút mỗi bàn</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
}

add_action('s195_content_imported', static function () {
    $copy = array(
        'ho-so-cau-thu' => 'Một tên đầy đủ có thể được rút gọn theo nhiều cách trên phiếu và trên sơ đồ. Khi tra người có họ kép, hãy giữ lại cả hai phần họ rồi đối chiếu với đội bóng ở mùa cần tìm. Chỉ một chữ cái đứng trước họ thường chưa đủ để phân biệt hai anh em cùng thi đấu cho một đội.',
        'vi-tri-so-ao' => 'Bạn nhớ chiếc áo số 9 nhưng lại thấy cầu thủ ấy đứng sát đường biên trên sơ đồ? Số áo dùng để nhận diện người trong danh sách đăng ký. Để hiểu vị trí xuất phát của anh, hãy nhìn thêm hàng ngang trên sơ đồ, phía sân của đội nhà và những cầu thủ đứng cạnh ở trận đang xem.',
        'so-lieu-thi-dau' => 'Khi tính số phút trung bình mỗi lần ra sân, bạn cần đếm cả những lần cầu thủ vào thay người. Nếu chỉ chia cho số lần đá chính, bạn có thể thu được kết quả cao bất thường. Các câu hỏi về tổng phút, kiến tạo và cách quy đổi số bàn về cùng thời lượng đều thuộc mục này.',
        'su-nghiep-doi-bong' => 'Mốc đầu tiên bạn tìm thấy trong lịch của đội mới có thể là một trận giao hữu. Để ghi lại lần ra mắt ở giải vô địch, hãy lọc riêng các trận thuộc giải đó rồi tìm ngày cầu thủ thực sự vào sân. Ngày công bố chuyển đội và ngày thi đấu đầu tiên có thể cách nhau khá lâu.',
        'chan-thuong-the-phat' => 'Một thẻ đỏ trên dòng diễn biến cho biết sự việc xảy ra trong trận. Muốn biết cầu thủ phải nghỉ trận nào, cần xem thêm quyết định kỷ luật và giải đấu áp dụng. Với chấn thương, hãy phân biệt thời điểm cầu thủ rời sân với thời điểm câu lạc bộ công bố thông tin về tình trạng của anh.',
        'hien-thi-ho-so' => 'Nếu ảnh che mất tên hoặc chữ cuối của họ bị cắt trên điện thoại, hãy thử mở cùng phiếu theo chiều ngang. Khi báo lỗi, nêu rõ phần nào xuất hiện trở lại sau khi xoay màn hình. Chi tiết ấy giúp phân biệt lỗi bố cục với trường hợp dữ liệu gốc đã ghi tên dưới dạng rút gọn.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s195_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s195_intro_added', 1);
        }
    }
});

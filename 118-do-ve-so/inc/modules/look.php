<?php
defined('ABSPATH') || exit;

function s169_stamp_mark(int $no): string
{
    $waves = '';
    foreach (array(20, 28, 36) as $y) {
        $waves .= '<path d="M-6 ' . $y . 'q6 -6 12 0t12 0 12 0 12 0"/>';
    }
    return '<svg class="s169-letter-mark" viewBox="0 0 60 72" aria-hidden="true"><rect class="s169-letter-edge" x="3" y="3" width="54" height="66"/><rect class="s169-letter-fill" x="8" y="8" width="44" height="56"/><text x="30" y="46">' . $no . '</text><g transform="translate(-4 34)">' . $waves . '</g></svg>';
}

function s169_ui_post(array $p): string
{
    $no = (int) array_search($p['cat'], array_column(s169_post_cats(), 'name'), true) + 1;
    return '<article class="s169-letter s169-letter-' . $no . '"><a href="' . esc_url($p['url']) . '"><div><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '<time datetime="' . esc_attr(s169_time('c', $p['ts'])) . '">' . esc_html(s169_time('d/m/Y', $p['ts'])) . '</time></p></div>' . s169_stamp_mark($no) . '</a></article>';
}

function s169_ui_board(array $draw): string
{
    if (count($draw['boards']) > 1) {
        return '<div class="s169-formbox-sheet">' . s169_prizes_wide($draw) . '</div>';
    }
    $html = '';
    foreach ($draw['boards'] as $board) {
        $html .= '<div class="s169-formbox-sheet"><p class="s169-formbox-name"><b>' . s169_lot_place_link((string) $board['id'], esc_html($board['name'])) . '</b><time datetime="' . esc_attr($draw['day']) . '">' . esc_html(s169_weekday($draw['day']) . ', ' . s169_time('d/m/Y', s169_day_ts($draw['day']))) . '</time></p>' . s169_prizes($draw['region'], $board) . '<details class="s169-formbox-tails"><summary>Xem bảng hai số cuối</summary>' . s169_tails($board) . '</details></div>';
    }
    return $html;
}

function s169_ticket_form(string $number = '', string $day = '', string $place = ''): string
{
    $html = '';
    $places = s169_lot_places();
    if ($day === '') {
        $done = array_filter(s169_lot_history('mn', 2)['items'], fn ($d) => $d['state'] === 'complete');
        $day = $done ? (string) reset($done)['day'] : s169_day();
    }
    if ($place === '' && s169_day_ok($day)) {
        $n = (int) s169_time('N', s169_day_ts($day));
        $place = (string) array_key_first(array_filter($places['mn'] ?? array(), fn ($p) => in_array($n, $p['days'], true)));
    }
    foreach (array('mn', 'mt') as $region) {
        $html .= '<optgroup label="' . esc_attr(S169_REGIONS[$region][0]) . '">';
        foreach ($places[$region] ?? array() as $id => $p) {
            $html .= '<option value="' . esc_attr((string) $id) . '" data-days="' . esc_attr(implode(' ', array_unique($p['days']))) . '"' . ($place === (string) $id ? ' selected' : '') . '>' . esc_html($p['name']) . '</option>';
        }
        $html .= '</optgroup>';
    }
    $html .= '<optgroup label="Miền Bắc"><option value="mb" data-days="1 2 3 4 5 6 7"' . ($place === 'mb' ? ' selected' : '') . '>Miền Bắc, mọi tỉnh</option></optgroup>';
    return '<form class="s169-window" method="get" action="' . esc_url(s169_url('lot-ticket')) . '" data-window>'
        . '<label class="s169-window-number"><span>Dãy số in trên vé</span><input type="text" name="ve" inputmode="numeric" autocomplete="off" pattern="\d{5,6}" minlength="5" maxlength="6" placeholder="000000" value="' . esc_attr($number) . '" required></label>'
        . '<div class="s169-window-row"><label><span>Đài</span><select name="dai">' . $html . '</select></label><label><span>Ngày quay</span><input type="date" name="ngay" min="' . s169_day(-60) . '" max="' . s169_day() . '" value="' . esc_attr($day) . '" required></label><button type="submit" class="s169-button">Dò vé</button></div>'
        . '<p class="s169-window-hint" data-hint aria-live="polite">Vé miền Bắc có 5 chữ số. Vé miền Nam và miền Trung có 6 chữ số.</p></form>';
}

function s169_belt(): string
{
    $html = '';
    $lists = array();
    foreach (array('mn', 'mt', 'mb') as $region) {
        $lists[$region] = s169_lot_history($region, 4)['items'];
    }
    for ($i = 0; $i < 4; $i++) {
        foreach ($lists as $region => $items) {
            foreach ($items[$i]['boards'] ?? array() as $board) {
                $top = (string) ($board['prizes']['db'][0] ?? '');
                if (!preg_match('/^\d+$/', $top)) {
                    continue;
                }
                $day = $items[$i]['day'];
                $html .= '<li><a class="s169-tear s169-tear-' . $region . '" href="' . esc_url(s169_url('lot-region', array($region, $day))) . '"><span><b>' . esc_html($board['name']) . '</b><time datetime="' . esc_attr($day) . '">' . esc_html(s169_time('d/m', s169_day_ts($day))) . '</time></span><strong>' . esc_html($top) . '</strong><small>Giải đặc biệt ' . esc_html(S169_REGIONS[$region][0]) . '</small></a></li>';
            }
        }
    }
    if ($html === '') {
        return '';
    }
    return '<section class="s169-belt" aria-labelledby="s169-belt-name"><div class="s169-casing s169-belt-head"><h2 id="s169-belt-name">Vé đặc biệt vừa mở thưởng</h2><button type="button" data-belt aria-pressed="false">Dừng băng chuyền</button></div><div class="s169-belt-track"><div class="s169-belt-run"><ul>' . $html . '</ul><ul aria-hidden="true" inert>' . $html . '</ul></div></div><div class="s169-belt-wheels" aria-hidden="true"></div></section>';
}

function s169_tail_guide(string $region, string $title, string $lead): string
{
    $sizes = S169_SIZES[$region];
    $many = $sizes['db'][1];
    $sets = array();
    foreach (array_reverse($sizes, true) as $key => [, $digits]) {
        $sets[$digits][] = $key;
    }
    ksort($sets);
    $html = '';
    foreach ($sets as $digits => $keys) {
        $names = array_map(fn ($k) => S169_PRIZES[$k], $keys);
        $name = count($names) > 2 ? $names[0] . ' tới ' . mb_strtolower(end($names)) : implode(' và ', array_map(fn ($x, $i) => $i ? mb_strtolower($x) : $x, $names, array_keys($names)));
        $cells = '';
        for ($i = 0; $i < $many; $i++) {
            $cells .= '<i data-cell="' . ($many - $i) . '"' . ($i >= $many - $digits ? ' class="s169-is-used"' : '') . '></i>';
        }
        $html .= '<li><span class="s169-manual-cells" aria-hidden="true">' . $cells . '</span><b>' . esc_html($name) . '</b><small>' . ($digits === $many ? 'đủ ' . $digits . ' số' : $digits . ' số cuối') . '</small></li>';
    }
    return '<div class="s169-manual-set" data-guide="' . $many . '"><h3>' . esc_html($title) . '</h3><p>' . esc_html($lead) . '</p><ol>' . $html . '</ol></div>';
}

function s169_ledger(): string
{
    $days = array();
    foreach (array('mn', 'mt', 'mb') as $region) {
        foreach (s169_lot_history($region, 8)['items'] as $draw) {
            $days[$draw['day']][$region] = array_column($draw['boards'], 'name');
        }
    }
    krsort($days);
    $html = '';
    foreach (array_slice($days, 0, 7, true) as $day => $set) {
        $cells = '';
        foreach (array('mn', 'mt', 'mb') as $region) {
            $cells .= '<td data-name="' . esc_attr(S169_REGIONS[$region][0]) . '">' . (isset($set[$region]) ? '<a href="' . esc_url(s169_url('lot-region', array($region, $day))) . '">' . esc_html(implode(', ', $set[$region])) . '</a>' : '<span>Chưa quay</span>') . '</td>';
        }
        $html .= '<tr><th scope="row">' . esc_html(s169_weekday($day)) . ' <small>' . esc_html(s169_time('d/m', s169_day_ts($day))) . '</small></th>' . $cells . '</tr>';
    }
    return $html === '' ? '' : '<table class="s169-ledger"><thead><tr><th scope="col">Ngày trên vé</th><th scope="col">Miền Nam</th><th scope="col">Miền Trung</th><th scope="col">Miền Bắc</th></tr></thead><tbody>' . $html . '</tbody></table>';
}

add_action('s169_content_imported', static function () {
    $copy = array(
        'cach-do-tung-loai' => 'Một tờ vé miền Bắc và một tờ vé miền Trung có thể cùng kết thúc bằng hai số giống nhau. Để dò từng tờ, bạn cần chọn đúng loại bảng và biết mỗi hạng giải dùng bao nhiêu vị trí. Tư liệu ở đây giúp bạn lần từ chữ số ngoài cùng bên phải về phía trái, giữ cả các số 0 trong dãy.',
        'truoc-khi-do' => 'Nếu nhận một xấp vé từ người thân, hãy tách theo ngày quay trước rồi mới chia theo đài. Có những tờ trông gần giống nhau vì cùng nơi phát hành nhưng cách nhau cả tuần. Nhóm bài này dành cho lúc bạn đang tìm tên đài, kiểm tra ngày bị che dưới nếp gấp hoặc muốn ghi lại những tờ còn chờ kết quả.',
        'giai-de-bo-sot' => 'Một hàng có bảy dãy số có thể xuống thành nhiều dòng trên điện thoại. Khi chuyển sang hàng kế tiếp quá sớm, bạn dễ bỏ qua dãy cuối nằm sát mép bảng. Hãy tìm ở đây cách kiểm tra lại các hàng nhiều kết quả, phân biệt dãy có cùng phần đuôi và nhận ra trường hợp cần xem thêm thông báo của đài.',
        'cong-cu-do-ve' => 'Ô nhập, danh sách đài và bộ chọn ngày có những cách báo lỗi khác nhau. Khi một tờ đủ sáu số vẫn bị nhắc xem lại, thử đọc tên đài đang chọn trước khi sửa dãy. Mục công cụ giải thích ý nghĩa các tín hiệu trên màn hình và cách đối chiếu lại một kết quả bằng bảng công khai.',
        'da-trung-thi-lam-gi' => 'Sau khi thấy một dòng khớp, hãy giữ tờ giấy nguyên vẹn và so lại tên đài, ngày quay cùng hạng giải. Mục này giúp bạn phân biệt thông báo của công cụ với bước kiểm tra vé gốc. Nếu cần hỏi thêm, hãy tìm thông tin liên hệ do nơi phát hành công bố và tránh đưa ảnh đầy đủ của tờ vé lên mạng.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s169_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s169_intro_added', 1);
        }
    }
});

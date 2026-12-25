<?php
defined('ABSPATH') || exit;

const S145_LAND_CODES = array(
    'a' => 'vn jp kr kp cn sa ir iq id th my sg hk in jo om qa ae kw bh uz sy lb ye kh la mm ph bd np lk pk kg tj tm mn tw mo ps mv bt bn tl af',
    'phi' => 'ke za eg zm cm cd sd ss dz ao cg et ls rw ma tn ng gh sn ci ml bf tz ug zw bw mz mw na ga gm gn gw bj tg ne mr ly lr sl so bi sz er dj cv mg mu km td cf gq st sc',
    'my' => 'ar br co us mx cl pe uy py ec bo ve ca cr hn gt sv ni pa jm tt do ht cu aw cw sr gy bb bm gp mq gf bz ag dm gd lc vc kn pr ky bs',
    'dai-duong' => 'au nz fj pg sb vu nc pf ws to ck gu',
);

function s145_lands(): array
{
    return array('a' => 'Châu Á', 'au' => 'Châu Âu', 'phi' => 'Châu Phi', 'my' => 'Châu Mỹ', 'dai-duong' => 'Đại Dương');
}

function s145_land_of(array $l): string
{
    static $map = null;
    if ($map === null) {
        $map = array();
        foreach (S145_LAND_CODES as $key => $codes) {
            $map += array_fill_keys(explode(' ', $codes), $key);
        }
    }
    $code = strtolower(pathinfo((string) $l['flag'], PATHINFO_FILENAME));
    if ($code !== '') {
        return $map[$code] ?? 'au';
    }
    foreach (array('a' => 'AFC|ASEAN|Asian|AFF|Southeast|châu Á|Gulf|Arab', 'phi' => 'CAF|Afric|AFCON|châu Phi|COSAFA|CECAFA', 'my' => 'CONMEBOL|CONCACAF|Libertadores|Sudamericana|Recopa|Copa America|Nam Mỹ|Leagues Cup', 'dai-duong' => 'OFC|Oceania', 'au' => 'UEFA|Euro|châu Âu|C1|C2|C3') as $key => $words) {
        if (preg_match('/' . $words . '/iu', $l['name'])) {
            return $key;
        }
    }
    return '';
}

function s145_ui_event(array $e): string
{
    $side = fn (array $t) => '<span class="s145-float-team' . ($t['win'] ? ' s145-float-won' : '') . '">' . s145_logo($t, 40) . '<span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s145_event_open($e, 's145-float')
        . '<span class="s145-float-when"><b>' . esc_html($e['state'] === 'ns' || $e['state'] === 'ft' ? s145_time('H:i', $e['ts']) : ($e['label'] === 'Nghỉ giữa hiệp' ? 'Nghỉ' : $e['label'])) . '</b><small>' . esc_html($e['state'] === 'ft' ? $e['label'] : ($e['state'] === 'ns' ? s145_time('d/m', $e['ts']) : $e['note'])) . '</small></span>'
        . $side($e['home']) . $side($e['away'])
        . '<span class="s145-float-cup">' . esc_html($e['league']['name']) . '</span>'
        . s145_event_close($e);
}

function s145_ui_post(array $p): string
{
    $i = 0;
    foreach (s145_post_cats() as $k => $c) {
        $i = $c['name'] === $p['cat'] ? $k : $i;
    }
    return '<article class="s145-lane s145-hue-' . array_keys(s145_lands())[$i % 5] . '"><a href="' . esc_url($p['url']) . '"><time datetime="' . esc_attr(s145_time('c', $p['ts'])) . '">' . esc_html(s145_time('d/m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><span>' . esc_html($p['cat']) . '</span></a></article>';
}

function s145_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s145-horizon">' . s145_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s145_group_head(array $group): string
{
    $l = $group['league'];
    $name = esc_html($l['name']);
    return '<header class="s145-flagline s145-hue-' . (s145_land_of($l) ?: 'chung') . '">' . s145_league_mark($l) . '<h3>' . ($l['url'] !== '' ? '<a href="' . esc_url($l['url']) . '">' . $name . '</a>' : $name) . '</h3><span>' . esc_html($l['country']) . '</span></header>';
}

function s145_share_bar(array $lands, int $all): string
{
    $x = 0;
    $rects = $words = '';
    foreach (s145_lands() as $key => $name) {
        $n = count($lands[$key] ?? array());
        $w = $all ? 1000 * $n / $all : 0;
        $rects .= $n ? '<rect class="s145-share-' . $key . '" x="' . round($x, 1) . '" y="0" width="' . round($w, 1) . '" height="40"/>' : '';
        $words .= '<li class="s145-hue-' . $key . '"><a href="#chau-' . $key . '"><b>' . $n . '</b>' . esc_html($name) . '</a></li>';
        $x += $w;
    }
    return '<svg class="s145-share" viewBox="0 0 1000 40" preserveAspectRatio="none" aria-hidden="true">' . $rects . '</svg><ul class="s145-share-words">' . $words . '</ul>';
}

function s145_land_sort(array $events): array
{
    $rank = array('live' => 0, 'ns' => 1, 'ft' => 2, 'unk' => 3, 'off' => 4);
    $top = array_flip(S145_SITE['top_leagues']);
    usort($events, fn ($a, $b) => array($rank[$a['state']], $top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($rank[$b['state']], $top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
    return $events;
}

add_action('s145_content_imported', static function () {
    $copy = array(
        'to-chuc-va-giai-dau' => 'Một giải có thể mang tên châu lục, diễn ra ở một nước và quy tụ đội từ nhiều nước khác. Để biết ai quyết định lịch của giải, hãy bắt đầu từ tên đơn vị tổ chức ghi trong thông báo mùa đó. Tên sân hoặc quốc kỳ bên cạnh đội chủ nhà chỉ giải thích được một phần bối cảnh của trận.',
        'vong-loai' => 'Cùng là đội nhì bảng, có đội đã khép lại vòng loại trong khi đội khác vẫn phải chờ kết quả ở bảng bên cạnh. Câu hỏi cần đặt ra là giải xét riêng từng bảng hay còn so thành tích giữa các bảng. Hãy giữ lại số trận, tên giai đoạn và điều kiện đi tiếp trước khi đối chiếu hai đội.',
        'doi-tuyen-quoc-gia' => 'Một cầu thủ vừa xuất hiện trong màu áo câu lạc bộ có thể trở về tập trung cùng đội tuyển chỉ vài ngày sau. Để theo dõi đúng đợt tập trung, bạn hãy xem tên đối thủ, ngày đá và nhóm tuổi trong danh sách triệu tập. Những chi tiết này cũng giúp phân biệt các đội cùng mang tên một quốc gia.',
        'luat-quoc-te' => 'Một pha bóng bị thổi phạt và một suất vào vòng sau là hai câu hỏi cần tìm ở hai tài liệu khác nhau. Với tình huống trên sân, bạn cần biết diễn biến trước tiếng còi. Với thứ hạng, hãy tìm điều lệ đúng mùa của giải. Ghi rõ thời điểm giúp người đọc đối chiếu được phiên bản áp dụng cho trận đó.',
        'hieu-bong-da-the-gioi' => 'Nếu bạn quen xem các trận tối ở châu Âu, lịch bóng đá châu Mỹ trên điện thoại có thể khiến bạn lúng túng khi chọn ngày. Hãy thử theo một cặp đấu từ giờ địa phương tới giờ Việt Nam. Cùng phép đối chiếu ấy còn giúp bạn hiểu vì sao hai bản tin về một trận lại đề ngày xuất bản khác nhau.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s145_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s145_intro_added', 1);
        }
    }
});

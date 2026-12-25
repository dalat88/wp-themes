<?php
defined('ABSPATH') || exit;

function s109_sentence(array $e): string
{
    $home = '<b>' . esc_html($e['home']['name']) . '</b>';
    $away = '<b>' . esc_html($e['away']['name']) . '</b>';
    if ($e['home']['score'] === '' || $e['state'] === 'ns') {
        return $home . ' gặp ' . $away;
    }
    $gap = (int) $e['home']['score'] - (int) $e['away']['score'];
    $mark = ' <mark>' . esc_html(s109_event_score($e)) . '</mark>';
    if ($e['state'] === 'live') {
        return $home . ($gap > 0 ? ' đang dẫn ' : ($gap < 0 ? ' đang bị ' : ' đang hoà ')) . $away . ($gap < 0 ? ' dẫn' : '') . $mark;
    }
    if ($e['state'] !== 'ft') {
        return $home . ' gặp ' . $away . $mark;
    }
    $word = $gap > 2 ? ' thắng đậm ' : ($gap > 0 ? ' thắng ' : ($gap < -2 ? ' thua đậm ' : ($gap < 0 ? ' thua ' : ' hoà ')));
    return $home . $word . $away . $mark;
}

function s109_ui_event(array $e): string
{
    $what = $e['state'] === 'ns' ? s109_time('d/m', $e['ts']) : $e['label'];
    return s109_event_open($e, 's109-stroke') . '<span class="s109-stroke-time">' . esc_html(s109_time('H:i', $e['ts'])) . '<small>' . esc_html(str_replace('Nghỉ giữa hiệp', 'Nghỉ', $what)) . '</small></span><span class="s109-stroke-say">' . s109_sentence($e) . '<small>' . esc_html(implode(', ', array_filter(array($e['league']['name'], $e['note'])))) . '</small></span>' . s109_event_close($e);
}

function s109_ui_post(array $p): string
{
    return '<article class="s109-stroke s109-stroke-post"><a href="' . esc_url($p['url']) . '"><time class="s109-stroke-time" datetime="' . esc_attr(s109_time('c', $p['ts'])) . '">' . esc_html(s109_time('d/m', $p['ts'])) . '</time><h3>' . esc_html($p['title']) . '</h3><p>' . esc_html($p['cat']) . '</p></a></article>';
}

function s109_tape_video(array $v): string
{
    return '<div class="s109-stroke s109-stroke-video"><span class="s109-stroke-time">' . esc_html(s109_time('H:i', $v['ts'])) . '<small>Video</small></span>' . s109_video_card($v) . '</div>';
}

function s109_tape(array $events, array $videos, array $posts): string
{
    $rows = array();
    $add = function (string $kind, int $ts, string $html) use (&$rows): void {
        $rows[] = array($kind, $ts, '<li data-line="' . $kind . '">' . $html . '</li>');
    };
    $sort = fn ($a, $b) => $b['hot'] <=> $a['hot'];
    foreach (array('live' => 8, 'ns' => 7, 'ft' => 14) as $state => $max) {
        $set = s109_event_pick($events, $state);
        usort($set, $sort);
        foreach (array_slice($set, 0, $max) as $e) {
            $add($state, (int) $e['ts'], s109_ui_event($e));
        }
    }
    foreach ($videos as $v) {
        $add('video', $v['ts'], s109_tape_video($v));
    }
    foreach ($posts as $p) {
        $add('post', $p['ts'], s109_ui_post($p));
    }
    $rank = array('live' => 0, 'ns' => 1);
    usort($rows, fn ($a, $b) => array($rank[$a[0]] ?? 2, $a[0] === 'ns' ? $a[1] : -$a[1]) <=> array($rank[$b[0]] ?? 2, $b[0] === 'ns' ? $b[1] : -$b[1]));
    return '<ol class="s109-tape">' . implode('', array_column($rows, 2)) . '</ol>';
}

function s109_sifter(array $count): string
{
    $html = '';
    foreach (array('all' => 'Mọi tin', 'live' => 'Đang đá ' . $count['live'], 'ns' => 'Sắp đá', 'ft' => 'Vừa xong', 'video' => 'Video', 'post' => 'Bài') as $key => $name) {
        $html .= '<button type="button" data-wire="' . $key . '" aria-pressed="' . ($key === 'all' ? 'true' : 'false') . '">' . esc_html($name) . '</button>';
    }
    return '<div class="s109-sifter" role="group" aria-label="Lọc bản tin">' . $html . '</div>';
}

function s109_ledger(array $events): string
{
    $html = '';
    foreach (array_slice(s109_event_groups($events), 0, 9) as $group) {
        $html .= '<tbody><tr><th colspan="4" scope="rowgroup">' . ($group['league']['url'] !== '' ? '<a href="' . esc_url($group['league']['url']) . '">' . esc_html($group['league']['name']) . '</a>' : esc_html($group['league']['name'])) . '</th></tr>';
        foreach (array_slice($group['items'], 0, 3) as $e) {
            $score = $e['home']['score'] !== '' ? s109_event_score($e) : '';
            $html .= '<tr class="s109-is-' . esc_attr($e['state']) . '"><td>' . esc_html($e['state'] === 'live' ? $e['label'] : s109_time('H:i', $e['ts'])) . '</td><td>' . esc_html($e['home']['name']) . '</td><td>' . ($e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($score ?: 'xem') . '</a>' : esc_html($score)) . '</td><td>' . esc_html($e['away']['name']) . '</td></tr>';
        }
        $html .= '</tbody>';
    }
    return '<table class="s109-ledger"><colgroup><col><col><col><col></colgroup>' . $html . '</table>';
}

function s109_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s109-lede">' . s109_crumbs() . '<h1>' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p>' . esc_html($lead) . '</p>' : '') . $side . '</header>';
}

function s109_match_head(array $m): string
{
    $e = $m['event'];
    $team = fn (array $t) => ($t['url'] !== '' ? '<a href="' . esc_url($t['url']) . '">' : '<span>') . s109_logo($t, 40) . esc_html($t['name']) . ($t['url'] !== '' ? '</a>' : '</span>');
    $meta = array_filter(array($e['round'], s109_time('H:i d/m/Y', $e['ts']), $e['venue'], $m['referee'] !== '' ? 'Trọng tài ' . $m['referee'] : ''));
    return '<div class="s109-bulletin"><p>' . esc_html(implode('. ', array_filter(array($e['state'] === 'ns' ? s109_day_label(s109_time('Y-m-d', $e['ts'])) . ', ' . s109_time('H:i', $e['ts']) : $e['label'], $e['note'])))) . '</p><p class="s109-bulletin-say">' . s109_sentence($e) . '</p><div class="s109-bulletin-teams">' . $team($e['home']) . $team($e['away']) . '</div><p class="s109-bulletin-meta">' . ($e['league']['url'] !== '' ? '<a href="' . esc_url($e['league']['url']) . '">' . esc_html($e['league']['name']) . '</a>' : esc_html($e['league']['name'])) . '. ' . esc_html(implode(', ', $meta)) . '</p></div>';
}

add_action('s109_content_imported', static function () {
    $copy = array(
        'duong-di-cua-ban-thang' => 'Từ lúc bóng vào lưới đến lúc tên người ghi bàn xuất hiện trên bảng, bạn có thể nhận được vài thông tin cách nhau một quãng. Hãy ghi lại thứ tự bạn nhìn thấy tỷ số mới, phút của pha bóng và tên cầu thủ. Khi đối chiếu sau trận, bạn sẽ biết phần nào đến trước và phần nào được bổ sung.',
        'sua-va-dinh-chinh' => 'Một lời đính chính dễ theo dõi cần chỉ ra phần đã ghi trước đó và phần thay thế. Nếu bạn từng báo nhầm cầu thủ ghi bàn, hãy nhắc lại tên hai đội và tỷ số ở thời điểm ấy. Người nhận có thể tìm đúng tình huống để sửa ghi chép của mình dù trận đã có thêm bàn.',
        'var-va-tro-tai' => 'Khi bạn thấy cầu thủ ăn mừng rồi trận dừng lâu, hãy tìm thông báo về tình huống đang được xem xét. Đoạn quay chậm có thể cho bạn thêm góc nhìn nhưng chưa cho biết quyết định cuối của trọng tài. Khi viết lại diễn biến, hãy giữ riêng lúc bóng vào lưới và lúc có quyết định về bàn thắng.',
        'cac-loai-cap-nhat' => 'Đổi sân, đổi giờ và đổi tỷ số đều có thể khiến một dòng tin trông khác lần bạn xem trước. Hãy tìm phần vừa thay đổi trước khi gửi tiếp. Với người sắp đi xem, tên sân mới có thể là chi tiết quan trọng nhất. Với người theo dõi từ xa, họ có thể chỉ cần giờ bóng lăn mới.',
        'kiem-chung-ban-cap-nhat' => 'Hai ảnh chụp cùng trận nhưng khác tỷ số có thể đều ghi đúng ở hai thời điểm. Hãy xem tên đối thủ, ngày thi đấu và đồng hồ trên sân trước khi so giờ người khác gửi ảnh. Một ảnh được gửi muộn vẫn có thể chụp từ đầu hiệp, khi bàn thắng bạn vừa xem còn chưa diễn ra.',
    );
    foreach ($copy as $slug => $description) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term && trim($term->description) === '' && !get_term_meta($term->term_id, '_s109_intro_added', true)) {
            $result = wp_update_term($term->term_id, 'category', array('description' => $description));
            if (!is_wp_error($result)) update_term_meta($term->term_id, '_s109_intro_added', 1);
        }
    }
});

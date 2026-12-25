<?php
defined('ABSPATH') || exit;

const S180_LEAD = array('nfl NFL', 'nfl NCAA', 'basketball NBA', 'basketball Euroleague', 'volleyball Club World Championship', 'volleyball Champions League Women', 'baseball LMP', 'baseball LIDOM', 'hockey NHL', 'hockey KHL', 'hockey AHL', 'handball Champions League', 'handball Bundesliga');

const S180_RACE = array(25, 18, 15, 12, 10, 8, 6, 4, 2, 1);

const S180_SIGNALS = array(
    array('yellow', 'Cờ vàng', 'Có nguy hiểm phía trước. Giảm tốc, cấm vượt.'),
    array('red', 'Cờ đỏ', 'Phiên chạy bị dừng. Các xe chậm lại, về làn pit.'),
    array('blue', 'Cờ xanh dương', 'Xe nhanh hơn sắp bắt vòng. Nhường đường.'),
    array('green', 'Cờ xanh lá', 'Hết đoạn nguy hiểm. Được đua bình thường.'),
    array('black', 'Cờ đen', 'Tay đua bị loại, phải đưa xe về khu kỹ thuật.'),
    array('check', 'Cờ ca rô', 'Kết thúc phiên chạy hoặc chặng đua.'),
);

const S180_WEEKEND = array(
    'Cuối tuần thường' => array('Thứ Sáu' => array('Chạy thử 1', 'Chạy thử 2'), 'Thứ Bảy' => array('Chạy thử 3', 'Phân hạng'), 'Chủ nhật' => array('Chặng chính')),
    'Cuối tuần có nước rút' => array('Thứ Sáu' => array('Chạy thử 1', 'Phân hạng nước rút'), 'Thứ Bảy' => array('Chạy nước rút', 'Phân hạng'), 'Chủ nhật' => array('Chặng chính')),
);

function s180_event_groups(array $events): array
{
    $groups = array();
    foreach ($events as $e) {
        $key = $e['sport'] . $e['league']['id'];
        $groups[$key] ??= array('league' => $e['league'], 'items' => array());
        $groups[$key]['items'][] = $e;
    }
    $order = array_flip(S180_LEAD);
    $rank = fn (array $g): array => array($order[$g['items'][0]['sport'] . ' ' . $g['league']['name']] ?? 99, -count($g['items']));
    uasort($groups, fn ($a, $b) => $rank($a) <=> $rank($b));
    return array_values($groups);
}

function s180_ui_event(array $e): string
{
    $marks = '';
    foreach ($e['parts'] as $i => [$a, $b]) {
        if ((int) $a + (int) $b > 0 || ($e['sport'] === 'baseball' && $i < 9)) {
            $marks .= '<i class="s180-timing-' . ((int) $a > (int) $b ? 'home' : ((int) $a < (int) $b ? 'away' : 'even')) . '">' . esc_html($a . '-' . $b) . '</i>';
        }
    }
    $row = fn (array $t, string $key): string => '<span class="s180-timing-row s180-timing-' . $key . 'row' . ($t['win'] ? ' s180-timing-won' : '') . '"><span>' . esc_html($t['name']) . '</span><b>' . esc_html((string) $t['score']) . '</b></span>';
    return s180_event_open($e, 's180-timing') . '<span class="s180-timing-when">' . esc_html($e['state'] === 'ns' ? s180_time('H:i', $e['ts']) : $e['label']) . '</span><span class="s180-timing-teams">' . $row($e['home'], 'home') . $row($e['away'], 'away') . '</span>' . ($marks !== '' ? '<span class="s180-timing-sectors">' . $marks . '</span>' : '') . s180_event_close($e);
}

function s180_car(int $tone): string
{
    return '<svg class="s180-car s180-car-' . $tone % 5 . '" viewBox="0 0 70 160" aria-hidden="true"><path class="s180-car-tyre" d="M3 28h13v28H3zM54 28h13v28H54zM1 108h16v34H1zM53 108h16v34H53z"/><path class="s180-car-arm" d="M16 38l14 8M54 38l-14 8M17 124h36"/><path class="s180-car-body" d="M6 6h58v10H42l3 46 10 12v34l-8 22v20h16v8H7v-8h16v-20l-8-22V74l10-12 3-46H6z"/><ellipse class="s180-car-seat" cx="35" cy="78" rx="8" ry="13"/><circle class="s180-car-helmet" cx="35" cy="80" r="6"/></svg>';
}

function s180_ui_post(array $p): string
{
    $tone = array_search($p['cat'], array_column(s180_post_cats(), 'name'), true);
    return '<article class="s180-slot"><a href="' . esc_url($p['url']) . '">' . s180_car((int) $tone) . '<span class="s180-slot-text"><span>' . esc_html($p['cat']) . '</span><h3>' . esc_html($p['title']) . '</h3><time datetime="' . esc_attr(s180_time('c', $p['ts'])) . '">' . esc_html(s180_time('d/m/Y', $p['ts'])) . '</time></span></a></article>';
}

function s180_page_head(string $title, string $lead = '', string $side = ''): string
{
    return '<header class="s180-document-head s180-corner"><div>' . s180_crumbs() . '<h1 class="s180-document-title">' . esc_html($title) . '</h1>' . ($lead !== '' ? '<p class="s180-document-lead">' . esc_html($lead) . '</p>' : '') . $side . '</div></header>';
}

function s180_lap(string $html, string $class = ''): string
{
    $kerb = fn (string $key): string => '<svg class="s180-kerb s180-kerb-' . $key . '" viewBox="0 0 100 100" aria-hidden="true"><path d="M0 5A95 95 0 0 1 95 100"/><path class="s180-kerb-red" pathLength="140" d="M0 5A95 95 0 0 1 95 100"/></svg>';
    return '<section class="s180-lap' . ($class !== '' ? ' ' . $class : '') . '">' . $kerb('in') . $kerb('out') . '<div class="s180-lap-in">' . $html . '</div></section>';
}

function s180_points_tower(): string
{
    $html = '';
    foreach (S180_RACE as $i => $n) {
        $sprint = max(0, 8 - $i);
        $html .= '<li><b>P' . ($i + 1) . '</b><svg aria-hidden="true"><rect class="s180-tower-race" width="' . 4 * $n . '%" height="20"/>' . ($sprint ? '<rect class="s180-tower-sprint" y="24" width="' . 4 * $sprint . '%" height="8"/>' : '') . '</svg><span class="s180-tower-main">' . $n . '</span><span class="s180-tower-side">' . ($sprint ?: '·') . '</span></li>';
    }
    return '<p class="s180-tower-key"><span>Chặng chính</span><span>Chạy nước rút</span></p><ol class="s180-tower">' . $html . '</ol>';
}

function s180_signals(): string
{
    $html = '';
    foreach (S180_SIGNALS as [$key, $name, $text]) {
        $check = '';
        for ($i = 0; $key === 'check' && $i < 24; $i++) {
            if (($i + intdiv($i, 6)) % 2 === 0) {
                $check .= 'M' . (14 + $i % 6 * 18) . ' ' . (14 + intdiv($i, 6) * 18) . 'h18v18h-18z';
            }
        }
        $html .= '<li><svg viewBox="0 0 130 120" aria-hidden="true"><path class="s180-signal-pole" d="M10 6v112"/><path class="s180-signal-' . $key . '" d="M14 14h108v72H14z"/>' . ($check !== '' ? '<path class="s180-signal-dark" d="' . $check . '"/>' : '') . '</svg><h3>' . esc_html($name) . '</h3><p>' . esc_html($text) . '</p></li>';
    }
    return '<ul class="s180-signals">' . $html . '</ul>';
}

function s180_weekend(): string
{
    $html = '';
    foreach (S180_WEEKEND as $name => $days) {
        $cells = '';
        foreach ($days as $day => $runs) {
            $cells .= '<li><h4>' . esc_html($day) . '</h4>' . implode('', array_map(fn ($r) => '<span' . ($r === 'Chặng chính' || $r === 'Chạy nước rút' ? ' class="s180-stint-race"' : '') . '>' . esc_html($r) . '</span>', $runs)) . '</li>';
        }
        $html .= '<div class="s180-stint"><h3>' . esc_html($name) . '</h3><ol>' . $cells . '</ol></div>';
    }
    return $html;
}

function s180_sport_gap(string $sport): string
{
    return s180_gap('Chưa có chặng nào trong nguồn', 'Nguồn dữ liệu của trang hiện không gửi lịch hay kết quả F1. Khi nguồn mở, trang tự hiện. Từ giờ tới lúc đó, chỗ này để trống chứ không điền số đoán.')
        . '<p><a class="s180-button" href="' . esc_url(s180_view_link('tool')) . '">Tự cộng điểm tay đua</a></p>' . s180_section('Đọc về một cuối tuần đua', s180_post_grid(s180_posts(6, 'cuoi-tuan-dua')));
}

function s180_groups(array $events, int $max = 0): string
{
    $html = '';
    foreach (s180_event_groups($events) as $i => $group) {
        if ($max && $i >= $max) {
            break;
        }
        usort($group['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
        $list = '<div class="s180-team-list">' . implode('', array_map('s180_ui_event', $group['items'])) . '</div>';
        $html .= $i < 1
            ? '<section class="s180-team" data-group>' . s180_group_head($group) . $list . '</section>'
            : '<details class="s180-fold" data-group><summary><b>' . esc_html($group['league']['name']) . '</b><span>' . esc_html($group['league']['country']) . '</span><i>' . count($group['items']) . ' trận</i></summary>' . $list . '</details>';
    }
    return $html;
}

function s180_sport_word(string $sport): string
{
    $name = S180_SPORTS[$sport][0];
    return mb_strtolower(mb_substr($name, 0, 1)) . mb_substr($name, 1);
}

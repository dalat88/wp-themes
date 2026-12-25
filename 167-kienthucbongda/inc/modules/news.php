<?php
defined('ABSPATH') || exit;

function s298_post_cats(): array
{
    return array_map(fn ($t) => array('slug' => $t->slug, 'name' => $t->name, 'url' => (string) get_category_link($t), 'count' => (int) $t->count), get_categories(array('hide_empty' => true, 'number' => 12)));
}

function s298_cat_nav(string $here = ''): string
{
    $html = '';
    foreach (s298_post_cats() as $c) {
        $html .= '<a href="' . esc_url($c['url']) . '"' . ($c['slug'] === $here ? ' aria-current="page"' : '') . '>' . esc_html($c['name']) . ' <small>' . $c['count'] . '</small></a>';
    }
    return $html === '' ? '' : '<nav class="s298-cats" aria-label="Chuyên mục bài viết">' . $html . '</nav>';
}

function s298_posts_zone(string $title, int $max = 6): string
{
    $posts = s298_posts($max);
    return $posts ? s298_section($title, s298_post_grid($posts), (string) get_permalink((int) get_option('page_for_posts'))) : '';
}

function s298_view_source(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $names = array('football' => array('Bóng đá', 'Lịch, tỷ số, bảng xếp hạng, đội hình và số liệu trận'), 'market' => array('Tỷ lệ', 'Giá trước trận, giá trong trận và mức thay đổi'), 'video' => array('Video bóng đá', 'Danh sách video trên YouTube của chủ sở hữu'), 'sports' => array('Thể thao khác', 'Lịch và tỷ số theo ngày, giữ khoảng bốn ngày quanh hôm nay'), 'esports' => array('Thể thao điện tử', 'Trận, giải, kết quả từng ván'), 'lottery' => array('Xổ số', 'Kết quả ba miền và các loại vé Vietlott'));
    $rows = array();
    foreach (S298_SITE['feeds'] as $feed) {
        $rows[] = array($names[$feed][0], $names[$feed][1]);
    }
    $feed = S298_Feed::get(str_replace('{day}', str_replace('-', '', s298_day()), S298_SITE['probe']));
    $state = array('ok' => 'Đang đọc được', 'stale' => 'Đang gián đoạn, dùng bản lưu', 'missing' => 'Nguồn báo chưa có dữ liệu', 'error' => 'Không kết nối được')[$feed['state']];
    return array('html' => s298_numbers(array(array('Nguồn', 'api.383.im'), array('Tình trạng', $state), array('Lần đọc gần nhất', $feed['at'] ? s298_time('H:i d/m/Y', $feed['at']) : 'Chưa có'), array('Múi giờ', 'Việt Nam, UTC+7')))
        . s298_section('Trang này đọc những gì', s298_table(array('Nhóm dữ liệu', 'Nội dung'), $rows))
        . s298_section('Khi nguồn gặp sự cố', '<p>Trang hiện bản đã lưu kèm giờ lưu. Nếu chưa có bản lưu, trang báo rõ là chưa đọc được nguồn. Không có số liệu nào được điền tay.</p>'), 'index' => false, 'ttl' => 300);
}

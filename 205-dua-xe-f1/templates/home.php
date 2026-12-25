<?php
defined('ABSPATH') || exit;

$races = s180_sp_span(-1, 1, array('formula-1'));
$counts = array_count_values(array_column(s180_sp_day(s180_day())['items'], 'sport'));
arsort($counts);
$news = (string) get_permalink((int) get_option('page_for_posts'));
$cats = s180_post_cats();
$posts = array_merge(...array_map(fn ($c) => s180_posts(1, $c['slug']), $cats), ...array_map(fn ($c) => s180_posts(1, $c['slug'], 1), $cats));
$sign = '';
foreach ($cats as $cat) {
    $sign .= '<a href="' . esc_url($cat['url']) . '">' . esc_html($cat['name']) . '</a>';
}
$first = '<div class="s180-pole"><h1>Đua xe F1</h1><p>Chọn hạng về đích của một tay đua trong sáu chặng, bảng tính sẽ cộng điểm giúp bạn.</p>'
    . ($races['items'] ? '' : '<p class="s180-pole-note">Trang chưa có lịch và kết quả từng chặng vì nguồn dữ liệu chưa mở F1. Mọi phần còn lại vẫn dùng được.</p>')
    . ($posts ? '<a class="s180-button" href="' . esc_url($cats[0]['url'] ?? $news) . '">Một cuối tuần đua gồm gì</a>' : '') . '</div><div class="s180-pole-tool">' . s180_tool('f1') . '</div>';
?>
<div class="s180-circuit">
    <?php echo s180_lap($first, 's180-lap-first'); ?>
    <?php if ($races['items']) : ?>
        <?php echo s180_lap('<h2>Chặng quanh hôm nay</h2>' . s180_groups($races['items'])); ?>
    <?php endif; ?>
    <?php echo s180_lap('<h2>Mười người đầu được mấy điểm</h2><p class="s180-lap-lead">Hạng nhất hơn hạng nhì bảy điểm. Từ hạng 11 trở xuống ra về tay trắng.</p>' . s180_points_tower()); ?>
    <?php if ($posts) : ?>
        <?php echo s180_lap('<h2>Lưới bài viết</h2><p class="s180-lap-sign">' . $sign . '</p><div class="s180-mosaic">' . implode('', array_map('s180_ui_post', $posts)) . '</div><p class="s180-lap-more"><a href="' . esc_url($news) . '">Xem cả đoàn xe</a></p>'); ?>
    <?php endif; ?>
    <?php echo s180_lap('<h2>Sáu lá cờ phải thuộc</h2>' . s180_signals()); ?>
    <?php echo s180_lap('<h2>Ba ngày, hai kiểu lịch</h2><p class="s180-lap-lead">Đa số chặng theo khung này. Vài chặng đua vào tối thứ Bảy nên mọi phiên sớm hơn một ngày.</p>' . s180_weekend() . ($counts ? '<p class="s180-lap-else">Hôm nay không có đua thì vẫn còn <b>' . array_sum($counts) . ' trận môn khác</b>, đông nhất là ' . esc_html(s180_sport_word((string) array_key_first($counts))) . '. <a href="' . esc_url(s180_view_link('sport-day')) . '">Xem tỷ số</a></p>' : ''), 's180-lap-last'); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s180-prose s180-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

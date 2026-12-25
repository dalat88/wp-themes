<?php
defined('ABSPATH') || exit;

$day = s108_fb_day(s108_day());
$sets = s108_regions($day['items']);
$count = s108_event_counts($day['items']);
$table = s108_fb_table(2);
$lands = count(array_filter(array_diff_key($sets, array('cup' => 1))));
$map = '<section class="s108-worldlist"><div class="s108-worldlist-say"><h1>Livescore quốc tế</h1><p>' . esc_html($count['all'] . ' trận ở ' . $lands . ' vùng hôm nay, ' . $count['live'] . ' trận đang đá. Vùng sẫm là nơi đang đêm.') . '</p></div>' . s108_map($day['items']) . '</section>';
$cups = $sets['cup'] ? '<section class="s108-cups"><header><h2>Cúp nhiều nước</h2><p>' . count($sets['cup']) . ' trận</p></header><div class="s108-cups-row">' . implode('', array_map('s108_ui_event', array_slice($sets['cup'], 0, 4))) . '</div></section>' : '';
echo s108_live('atlas', $map . '<div class="s108-envelope">' . ($day['items'] ? s108_lands($sets) . $cups : s108_state($day, 'Hôm nay bản đồ chưa có điểm sáng nào.')) . s108_stamp($day) . '</div>');
?>
<div class="s108-envelope s108-desk">
    <?php if ($reads = s108_posts(8)) : ?>
        <section>
            <header><h2>Thư từ các giải xa</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Toàn bộ bài</a></header>
            <?php echo s108_post_grid($reads); ?>
        </section>
    <?php endif; ?>
    <section>
        <header><h2><?php echo esc_html($table['league']['name']); ?></h2><a href="<?php echo esc_url(s108_url('standings')); ?>">Bảng các giải</a></header>
        <?php echo $table['items'] ? s108_rank_table($table['items'][0], (int) $table['league']['id'], 8, false) : s108_state($table, 'Giải chưa có thứ hạng.'); ?>
    </section>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s108-prose s108-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

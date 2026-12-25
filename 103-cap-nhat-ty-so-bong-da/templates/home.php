<?php
defined('ABSPATH') || exit;

$day = s109_fb_day(s109_day());
$count = s109_event_counts($day['items']);
$videos = s109_videos('live', 4);
$posts = s109_posts(9);
$table = s109_fb_table(S109_SITE['top_leagues'][0]);
?>
<div class="s109-holder s109-desk">
    <header class="s109-desk-head">
        <h1>Cập nhật tỷ số bóng đá</h1>
        <p><?php echo esc_html($count['live'] . ' trận đang đá, ' . $count['ft'] . ' trận đã xong, ' . $count['ns'] . ' trận chờ tới giờ.'); ?></p>
    </header>
    <?php echo s109_live('wire', '<div class="s109-desk-cols"><div class="s109-desk-main">' . s109_sifter($count) . ($day['items'] ? s109_tape($day['items'], $videos['items'], array_slice($posts, 0, 3)) : s109_state($day, 'Cuộn giấy hôm nay còn trắng.')) . '</div><aside class="s109-desk-side"><h2>Bảng trận</h2>' . s109_stamp($day) . ($day['items'] ? s109_ledger($day['items']) : '') . '<a class="s109-button" href="' . esc_url(s109_url('fixtures')) . '">Đủ ' . $count['all'] . ' trận hôm nay</a></aside></div>'); ?>
</div>
<div class="s109-holder s109-annex">
    <?php if ($posts) : ?>
        <section>
            <header><h2>Tư liệu bàn tin</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài</a></header>
            <?php echo s109_post_grid(array_slice($posts, 3)); ?>
        </section>
    <?php endif; ?>
    <section>
        <header><h2><?php echo esc_html($table['league']['name']); ?></h2><a href="<?php echo esc_url(s109_url('standings')); ?>">Giải khác</a></header>
        <?php echo $table['items'] ? s109_rank_table($table['items'][0], (int) $table['league']['id'], 8, false) : s109_state($table, 'Giải chưa có thứ hạng.'); ?>
    </section>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s109-prose s109-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

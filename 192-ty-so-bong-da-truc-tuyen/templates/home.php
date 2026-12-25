<?php
defined('ABSPATH') || exit;

$day = s102_fb_day(s102_day());
$n = s102_event_counts($day['items']);
$table = s102_fb_table(S102_SITE['top_leagues'][0]);
?>
<section class="s102-envelope s102-concourse">
    <div class="s102-concourse-say">
        <h1>Tỷ số bóng đá trực tuyến</h1>
        <p>Hôm nay bảng có <?php echo $n['all']; ?> trận: <?php echo $n['live']; ?> đang đá, <?php echo $n['ns']; ?> chưa tới giờ, <?php echo $n['ft']; ?> đã xong.</p>
    </div>
    <?php echo s102_live('depart', s102_departures($day) . s102_stamp($day)); ?>
</section>
<section class="s102-envelope s102-quays">
    <header>
        <h2>Tám sân ga, tám giải</h2>
        <p>Mỗi hàng là trận gần nhất sắp đá của giải đó.</p>
        <a href="<?php echo esc_url(s102_url('leagues')); ?>">Tìm giải khác</a>
    </header>
    <?php echo s102_platforms(); ?>
</section>
<div class="s102-paper">
    <div class="s102-envelope s102-paper-in">
        <section class="s102-timetable">
            <h2><?php echo esc_html($table['league']['name']); ?><small>Mười hai đội dẫn đầu</small></h2>
            <?php echo $table['items'] ? s102_rank_table($table['items'][0], (int) $table['league']['id'], 12) : s102_state($table, 'Giải chưa có thứ hạng ở mùa này.'); ?>
            <a class="s102-others" href="<?php echo esc_url(s102_url('standings')); ?>">Xem đủ thứ hạng các giải</a>
        </section>
        <?php if ($reads = s102_posts(6)) : ?>
            <section class="s102-window">
                <h2>Cầm vé đọc trong lúc chờ</h2>
                <?php echo s102_post_grid($reads); ?>
                <a class="s102-others" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở quầy bài viết</a>
            </section>
        <?php endif; ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s102-prose s102-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

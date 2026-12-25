<?php
defined('ABSPATH') || exit;

$day = s105_fb_day(s105_day());
$live = s105_fb_live();
$hot = s105_fb_hot(12);
$n = s105_event_counts($day['items']);
?>
<div class="s105-casing s105-bento">
    <section class="s105-tile s105-tile-hello s105-tile-big">
        <h1>Livescore hôm nay</h1>
        <ul>
            <li><b><?php echo $n['live']; ?></b><span>đang đá</span></li>
            <li><b><?php echo $n['ns']; ?></b><span>chưa đá</span></li>
            <li><b><?php echo $n['ft']; ?></b><span>đã xong</span></li>
        </ul>
        <p><a href="<?php echo esc_url(s105_url('fixtures')); ?>">Mở đủ <?php echo $n['all']; ?> trận</a><a href="<?php echo esc_url(s105_url('results')); ?>">Kết quả</a></p>
    </section>
    <?php echo s105_live('bento', s105_bento($day, $live, $hot)); ?>
</div>
<section class="s105-casing s105-nook">
    <?php if ($reads = s105_posts(6)) : ?>
        <header>
            <h2>Mới xem bóng đá thì đọc từ đây</h2>
            <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài viết</a>
        </header>
        <?php echo s105_post_grid($reads); ?>
    <?php endif; ?>
    <?php echo s105_stamp($day); ?>
</section>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s105-prose s105-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

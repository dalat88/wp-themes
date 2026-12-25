<?php
defined('ABSPATH') || exit;

$live = s150_videos('live', 13);
$news = s150_videos('news', 12);
$lists = s150_videos('playlists', 12);
$main = $live['items'][0] ?? $news['items'][0] ?? null;
$rest = array('items' => array_slice($live['items'], 1)) + $live;
$day = s150_fb_hot(6, S150_SITE['top_leagues']);
$posts = array();
foreach (array(0, 1) as $turn) {
    foreach (s150_post_cats() as $c) {
        $posts = array_merge($posts, s150_posts(1, $c['slug'], $turn));
    }
}
?>
<section class="s150-screenroom">
    <h1>Video bóng đá</h1>
    <div class="s150-viewport">
        <?php echo $main ? str_replace('mqdefault', 'hqdefault', s150_video_card($main)) : s150_none($live, 'Máy chiếu đang chờ phim mới.'); ?>
    </div>
    <?php echo s150_seats(); ?>
</section>
<div class="s150-rows">
    <?php
    echo s150_film_row('A', 'Theo trận', 'Bàn thắng và pha hay, mới đăng đứng trước.', $rest);
    echo s150_film_row('B', 'Bản tin', 'Tin nhanh, họp báo, bên lề.', $news);
    echo s150_film_row('C', 'Danh sách phát', 'Những loạt clip do các kênh tự xếp.', $lists);
    ?>
</div>
<section class="s150-boxoffice">
    <div class="s150-envelope">
        <header>
            <h2>Suất sắp chiếu</h2>
            <p>Vé in giờ bóng lăn ở Việt Nam. Trang không phát trực tiếp trận đấu.</p>
            <a href="<?php echo esc_url(s150_url('fixtures')); ?>">Trọn lịch đấu</a>
        </header>
        <?php echo $day['items'] ? s150_live('hot', '<div class="s150-boxoffice-set">' . implode('', array_map('s150_ui_event', $day['items'])) . '</div>') : s150_state($day, 'Chưa có suất nào mở bán.'); ?>
    </div>
</section>
<?php if ($posts) : ?>
    <section class="s150-envelope s150-posterwall">
        <header>
            <h2>Phim để đọc</h2>
            <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi tấm áp phích</a>
        </header>
        <div class="s150-posterwall-set"><?php echo implode('', array_map('s150_ui_post', $posts)); ?></div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s150-prose s150-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

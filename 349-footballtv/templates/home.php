<?php
defined('ABSPATH') || exit;

$set = s243_channels();
$clips = s243_clip_list('.', 8, 'MMA|futsal');
$text = s243_stories_fresh(9);
$live = s243_fb_live();
?>
<div class="s243-room">
    <div class="s243-room-head">
        <h1>Bóng đá TV</h1>
        <p>Tám kênh, mỗi kênh một giải. Vặn núm để đổi kênh.</p>
    </div>
    <?php echo s243_live('telly', s243_telly($set), true, s243_day()); ?>
    <p class="s243-room-note">Màn hình này hiện giờ đá, tỷ số và diễn biến. <b>Trận đấu không được phát ở đây</b>, và nguồn dữ liệu cũng không cho biết đài nào phát. Clip phía dưới là của kênh YouTube chính chủ.</p>
    <?php echo s243_section('Băng hình mới nhất', $clips['items'] ? s243_video_grid($clips) : '', s243_url('video'), 'Tất cả clip'); ?>
    <div class="s243-pair">
        <?php echo s243_teletext($text['items']); ?>
        <?php echo s243_section($live['items'] ? 'Đang và sắp có sóng' : 'Sắp có sóng', '<div class="s243-family-list">' . implode('', array_map('s243_ui_event', array_slice(array_merge(array_slice($live['items'], 0, 6), $set['next']), 0, 9))) . '</div>', s243_url($live['items'] ? 'centre' : 'air'), $live['items'] ? 'Diễn biến' : 'Cả ngày'); ?>
    </div>
    <?php echo s243_posts_zone('Tạp chí kèm máy', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s243-prose s243-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

$wall = s241_wall(13);
$main = $wall['main'];
$ids = array_column($wall['tiles'], 'id');
$order = array_values(array_filter($wall['next'], fn ($e) => !in_array($e['id'], $ids, true) && (!$main || $e['id'] !== $main['event']['id'])));
$order = array_slice($order, 0, 14);
usort($order, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$clips = s241_clip_list('.', 8, 'MMA|futsal|buổi tập');
$done = s241_stories_fresh(6);
?>
<div class="s241-van-floor">
    <div class="s241-slate">
        <h1>Trực tiếp bóng đá hôm nay</h1>
        <p>Mỗi ô một trận. Viền đỏ là trận đang đá, viền xanh là trận đá kế tiếp.</p>
    </div>
    <?php echo s241_live('wall', s241_state($wall, 'Nguồn chưa xếp trận nào cho hôm nay và ngày mai.') . ($main ? '<div class="s241-wall">' . s241_wall_main($main) . implode('', array_map('s241_ui_event', $wall['tiles'])) . '</div>' : '')); ?>
    <p class="s241-tell"><b>Trang không phát hình trận đấu.</b> Tường ô chiếu tỷ số, phút và diễn biến bằng chữ. Phần hình là video do kênh chủ sở hữu đăng trên YouTube sau trận.</p>
    <div class="s241-desk">
        <?php echo s241_section('Bảng chạy tiếp theo', s241_run_sheet($order), s241_url('air'), 'Cả bốn ca'); ?>
        <?php echo s241_section('Vừa tắt đèn', s241_off_air($done['items']), s241_url('results'), 'Mọi kết quả'); ?>
    </div>
    <?php echo s241_section('Băng vừa gửi về', $clips['items'] ? s241_video_grid($clips) : '', s241_url('highlights'), 'Kho highlight'); ?>
    <?php echo s241_posts_zone('Sổ trực', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s241-prose s241-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

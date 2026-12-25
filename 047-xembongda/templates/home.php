<?php
defined('ABSPATH') || exit;

$line = s242_line_up();
$first = $line['items'][0] ?? null;
$queue = array_slice($line['items'], 1, 6);
usort($queue, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$live = s242_fb_live();
$clips = s242_clip_list('highlights?', 6, 'futsal');
$torn = s242_stories_fresh(6);
?>
<div class="s242-hall">
    <h1 class="s242-hall-title">Xem bóng đá hôm nay</h1>
    <?php echo s242_live('queue', ($first ? s242_big_ticket($first) . ($queue ? '<ol class="s242-queue">' . implode('', array_map(fn ($e) => '<li>' . s242_queue_stub($e) . '</li>', $queue)) . '</ol>' : '') : s242_none($line, 'Quầy chưa nhận được trận nào cho hôm nay và đêm nay.')), true, s242_day()); ?>
    <p class="s242-hall-note">Đây là quầy giờ đá. Trang <b>không bán vé và không phát hình trận đấu</b>. Lúc bóng lăn bạn theo dõi bằng tỷ số và diễn biến chữ, sau trận thì xem video do kênh chính chủ đăng.</p>
    <?php echo s242_section('Sơ đồ ghế từ giờ tới sáng mai', s242_seats($line['items']), s242_url('tonight'), 'Danh sách đêm nay', 's242-section-seats'); ?>
    <?php echo $live['items'] ? s242_section('Đã vào sân', s242_live('inside', '<div class="s242-slips">' . implode('', array_map('s242_ui_event', array_slice($live['items'], 0, 8))) . '</div>'), s242_url('centre'), 'Diễn biến từng trận') : ''; ?>
    <?php echo s242_section('Lỡ trận thì xem lại', $clips['items'] ? s242_video_grid($clips) : '', s242_url('highlights'), 'Cả tủ video'); ?>
    <?php echo s242_section('Vé đã xé', s242_torn($torn['items']), s242_url('results'), 'Kết quả từng ngày'); ?>
    <?php echo s242_posts_zone('Giấy dán ở quầy', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s242-prose s242-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

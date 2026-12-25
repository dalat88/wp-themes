<?php
defined('ABSPATH') || exit;

$clips = s244_clip_list('highlights?', 8, 'futsal');
$scores = s244_scores_for($clips['items']);
$short = s244_clip_list('focus cam|siêu phẩm|bàn thắng', 8, 'highlights?|futsal');
$done = s244_fb_day(s244_day(-1));
$end = s244_event_pick($done['items'], 'ft');
usort($end, 's244_big_first');
?>
<div class="s244-cut">
    <h1 class="s244-cut-title">Highlight bóng đá mới nhất</h1>
    <div class="s244-film" data-film>
        <?php foreach ($clips['items'] as $i => $clip) : ?>
            <?php echo s244_frame($clip, $i, count($clips['items']), $scores[$clip['id']] ?? null); ?>
        <?php endforeach; ?>
        <?php echo s244_state($clips, 'Nguồn video chưa có highlight nào. Kết quả các trận vẫn nằm ở phía dưới.'); ?>
    </div>
    <p class="s244-cut-note">Bạn đang xem <b>clip sau trận</b> từ YouTube. Trang không phát trực tiếp trận nào. <a href="<?php echo esc_url(s244_url('highlights')); ?>">Mở cả cuộn highlight</a></p>
    <?php echo s244_section('Đoạn phim ngắn: bàn thắng, pha bóng', $short['items'] ? s244_video_grid($short) : '', s244_url('video'), 'Thêm video'); ?>
    <?php echo s244_section('Kết quả nổi bật hôm qua', $end ? '<div class="s244-family-list">' . implode('', array_map('s244_ui_event', array_slice($end, 0, 12))) . '</div>' : '', s244_url('results'), 'Kết quả từng ngày'); ?>
    <?php echo s244_posts_zone('Ghi chú phòng dựng', 4); ?>
    <?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
        <div class="s244-prose"><?php echo apply_filters('the_content', $copy); ?></div>
    <?php endif; ?>
</div>

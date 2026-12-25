<?php
defined('ABSPATH') || exit;

S247_Feed::many(array_merge(array_map(fn ($i) => s247_fb_path('fixtures', s247_day($i)), range(0, 6)), array('football/video/live.json')));
$clips = s247_clip_list('highlights?', 4, 'MMA|futsal');
?>
<div class="s247-set">
    <div class="s247-set-head">
        <h1>Lịch phát sóng bóng đá hôm nay</h1>
        <p>Kéo kim tới giờ bạn rảnh, trận lăn bóng giờ đó hiện ra. Nguồn chỉ có giờ đá, <b>không có tên kênh truyền hình</b>, nên trang không đoán kênh và không phát hình trận đấu.</p>
    </div>
    <?php echo s247_tuner(); ?>
    <?php echo s247_section('Băng tần bảy ngày, các giải lớn', s247_week_bands(), s247_url('week'), 'Mở lịch tuần'); ?>
    <?php echo $clips['items'] ? s247_section('Nghe lại trận đã qua', s247_video_grid($clips), s247_url('highlights'), 'Thêm highlight') : ''; ?>
    <?php echo s247_posts_zone('Ghi bên mặt đài', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s247-prose s247-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

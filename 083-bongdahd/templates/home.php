<?php
defined('ABSPATH') || exit;

$clips = s248_clip_list('highlights?', 9, 'MMA|futsal');
$shots = $clips['items'];
$main = array_shift($shots);
$day = s248_fb_day(s248_day());
$n = s248_fb_totals($day['items']);
$all = count($day['items']);
$done = $all ? (int) round(100 * (int) $n['done'] / $all) : 0;
?>
<div class="s248-finder">
    <?php if ($main) : ?>
        <div class="s248-finder-shot"><?php echo s248_video_card($main, 's248-video-lens', 'eager'); ?></div>
    <?php endif; ?>
    <div class="s248-finder-text">
        <h1>Bóng đá HD</h1>
        <p>Clip sau trận mở thẳng từ kênh YouTube giữ bản quyền. Có Full HD hay không là do bản kênh đó tải lên, chọn ở bánh răng của trình phát. Trận đang đá thì ở đây chỉ có <b>tỷ số và diễn biến chữ</b>.</p>
        <?php if ($all) : ?>
            <div class="s248-power"><svg viewBox="0 0 64 28" width="64" height="28" aria-hidden="true"><rect x="1.500" y="1.500" width="55" height="25" rx="4"/><path d="M60 9v10"/><rect class="s248-power-fill" x="5" y="5" width="<?php echo (int) round(48 * $done / 100); ?>" height="18" rx="1"/></svg><span><b><?php echo (int) $n['done']; ?> trên <?php echo (int) $all; ?></b> trận hôm nay đã xong, <?php echo (int) $n['goals']; ?> bàn</span></div>
        <?php endif; ?>
    </div>
</div>
<div class="s248-sensor">
    <?php echo s248_section('Điểm lấy nét hôm nay', s248_focus_grid($day), s248_url('fixtures'), 'Toàn bộ lịch'); ?>
    <?php echo $shots ? s248_section('Cuộn clip gần đây', s248_video_grid(array('items' => $shots) + $clips), s248_url('highlights'), 'Thêm clip') : ''; ?>
    <?php echo s248_posts_zone('Sổ tay cầm máy', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s248-prose s248-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

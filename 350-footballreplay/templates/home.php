<?php
defined('ABSPATH') || exit;

$days = s250_back_days();
?>
<div class="s250-back">
    <div class="s250-back-head">
        <h1>Xem lại bóng đá</h1>
        <p>Kéo xuống là lùi về quá khứ, mỗi nấc một ngày. Clip từ kênh YouTube chính chủ, tỷ số đã chốt. Trang <b>không phát hình trận đang đá</b> và không có bản đủ 90 phút nếu kênh không đăng.</p>
    </div>
    <?php if ($days) : ?>
        <nav class="s250-scrub" data-scrub aria-label="Chọn ngày để tua tới">
            <ol>
                <?php foreach ($days as $day => $set) : ?>
                    <li><a href="#ngay-<?php echo esc_attr($day); ?>"><b><?php echo esc_html(s250_time('d', s250_day_ts($day))); ?></b><span><?php echo esc_html($day === s250_day() ? 'Nay' : s250_weekday($day, true)); ?></span></a></li>
                <?php endforeach; ?>
            </ol>
        </nav>
        <div class="s250-carousel"><?php foreach ($days as $day => $set) { echo s250_back_day($day, $set); } ?></div>
    <?php else : ?>
        <?php echo s250_gap('Chưa tua được', 'Nguồn chưa trả về kết quả của những ngày vừa qua. Hãy mở lại trang sau ít phút.'); ?>
    <?php endif; ?>
</div>
<div class="s250-back-more"><?php echo s250_posts_zone('Đáng tua lại', 4); ?></div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s250-prose s250-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

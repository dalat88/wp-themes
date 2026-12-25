<?php
defined('ABSPATH') || exit;

$clips = s246_goal_clips(10);
$main = array_shift($clips);
$days = s246_goal_days();
$lines = array_filter(array_map('s246_goal_line', array_slice($days['items'], 0, 3)));
$total = s246_fb_totals($days['items']);
?>
<div class="s246-mouth">
    <div class="s246-mouth-in">
        <div class="s246-mouth-main">
            <h1>Bàn thắng đẹp</h1>
            <p>Mỗi quả bóng mắc trên lưới là một clip. Chọn một quả, clip chạy ở khung này. Clip quay sau trận, trang <b>không có hình trực tiếp</b>.</p>
            <?php if ($main) : ?>
                <div class="s246-mouth-player" data-mouth><?php echo s246_video_card($main, 's246-video-main', 'eager'); ?></div>
            <?php else : ?>
                <?php echo s246_gap('Lưới đang trống', 'Nguồn video chưa trả về clip nào. Danh sách bàn thắng theo phút vẫn có ở bên dưới.'); ?>
            <?php endif; ?>
        </div>
        <?php if ($clips) : ?>
            <ul class="s246-knots"><?php echo implode('', array_map('s246_ball', $clips)); ?></ul>
        <?php endif; ?>
    </div>
</div>
<div class="s246-ground">
    <?php echo $lines ? s246_section('Bàn thắng mới nhất', '<p class="s246-tally"><b>' . (int) $total['goals'] . '</b> bàn trong ' . (int) $total['done'] . ' trận đã xong ' . esc_html(mb_strtolower(s246_day_label($days['day']))) . '. Chấm trên vạch là bàn của chủ nhà, chấm dưới là của đội khách.</p><div class="s246-minss">' . implode('', $lines) . '</div>', s246_url('results'), 'Tất cả kết quả') : ''; ?>
    <?php echo s246_section('Những trận nhiều bàn', $days['rich'] ? '<div class="s246-assembly-list">' . implode('', array_map('s246_ui_event', $days['rich'])) . '</div>' : '', s246_url('records'), 'Kỷ lục mùa giải'); ?>
    <?php echo s246_posts_zone('Quanh khung thành', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s246-prose s246-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

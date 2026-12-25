<?php
defined('ABSPATH') || exit;

$next = s184_es_next(6, 20);
$past = s184_es_past(200);
$show = $next['items'] ?: $past['items'];
$main = null;
foreach ($past['items'] as $e) {
    if ($main === null && $e['round'] === 'Chung kết tổng') {
        $main = $e;
    }
}
$main = $next['items'][0] ?? $main ?? ($past['items'][0] ?? null);
$side = array_values(array_filter($show, fn ($e) => $main === null || $e['id'] !== $main['id']));
$rank = s184_es_rank($past['items'], 14);
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s184-moongate s184-onlive-zone" id="s184-moongate" data-live>
    <ul class="s184-plaques s184-plaques-left"><?php echo implode('', array_map('s184_plaque', array_slice($side, 0, 4))); ?></ul>
    <div class="s184-moongate-disc">
        <h1><?php echo $next['items'] ? 'LPL: trận kế tiếp và kết quả' : 'LPL đang nghỉ giữa hai mùa'; ?></h1>
        <?php if ($main) : ?>
            <?php echo s184_event_open($main, 's184-moongate-match'); ?>
            <span class="s184-moongate-round"><?php echo esc_html(s184_phase($main) . ', ' . $main['season']); ?></span>
            <strong><?php echo esc_html($main['state'] === 'ns' ? s184_time('H:i', $main['ts']) : s184_event_score($main)); ?></strong>
            <span class="s184-moongate-names"><b><?php echo esc_html($main['home']['name']); ?></b><i>gặp</i><b><?php echo esc_html($main['away']['name']); ?></b></span>
            <time datetime="<?php echo esc_attr(s184_time('c', $main['ts'])); ?>"><?php echo esc_html(s184_time('H:i d/m/Y', $main['ts'])); ?></time>
            <?php echo s184_event_close($main); ?>
        <?php else : ?>
            <?php echo s184_none($past, 'Trang đang gom kết quả LPL các tháng trước, cần vài phút.'); ?>
        <?php endif; ?>
        <p><?php echo $next['items'] ? 'Giờ Việt Nam, tự làm mới khi vào trận.' : 'Nguồn chưa công bố trận LPL nào trong 20 ngày tới.'; ?></p>
    </div>
    <ul class="s184-plaques s184-plaques-right"><?php echo implode('', array_map('s184_plaque', array_slice($side, 4, 4))); ?></ul>
    <?php echo s184_clouds('s184-moongate-cloud'); ?>
</section>
<section class="s184-axis">
    <h2>Các chặng mùa này nối nhau ra sao</h2>
    <p>Đọc từ trái sang phải theo ngày thi đấu. <a href="<?php echo esc_url(s184_url('es-leagues')); ?>">Xem từng chặng</a></p>
</section>
<?php echo s184_silk(s184_es_leagues()); ?>
<?php if ($past['items']) : ?>
<section class="s184-axis s184-axis-gates">
    <h2>Dãy cửa những loạt đấu cuối</h2>
    <div class="s184-gates"><?php echo implode('', array_map('s184_ui_event', array_slice($past['items'], 8, 10))); ?></div>
    <a class="s184-button" href="<?php echo esc_url(s184_url('es-results')); ?>">Mở mọi kết quả LPL</a>
</section>
<?php endif; ?>
<?php if ($rank) : ?>
<section class="s184-axis s184-axis-moons">
    <h2>Trăng càng đầy, đội càng hay thắng</h2>
    <p>Phần sáng là tỷ lệ loạt thắng trong <?php echo count($past['items']); ?> loạt đã gom. Đội thắng nhiều loạt đứng trước.</p>
    <ol class="s184-moons"><?php echo implode('', array_map('s184_moon', $rank)); ?></ol>
    <a class="s184-axis-link" href="<?php echo esc_url(s184_url('es-teams')); ?>">Bảng thành tích từng đội</a>
</section>
<?php endif; ?>
<?php if ($reads = s184_posts(8)) : ?>
    <section class="s184-axis s184-axis-read">
        <h2>Đọc để hiểu LPL</h2>
        <?php echo s184_post_grid($reads, 's184-branch'); ?>
        <a class="s184-axis-link" href="<?php echo esc_url($read); ?>">Toàn bộ tư liệu</a>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s184-prose s184-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

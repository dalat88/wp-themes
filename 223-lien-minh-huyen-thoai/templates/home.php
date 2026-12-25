<?php
defined('ABSPATH') || exit;

$past = s182_es_past(700);
$next = s182_es_next(3, 20);
$near = array_slice($past['items'], 0, 7);
$big = $next['items'] ?: s182_big_ones($past['items'], 3);
$teams = s182_es_rank(array_filter($past['items'], fn ($e) => $e['hot'] >= 3), 7);
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s182-rift s182-onlive-zone" id="s182-rift" data-live>
    <?php echo s182_lanes('s182-rift-map'); ?>
    <div class="s182-jungle-one">
        <h1>Liên Minh Huyền Thoại trên ba đường</h1>
        <p><?php echo $next['items'] ? 'Đường giữa là loạt đấu sắp tới, giờ Việt Nam.' : 'Nguồn chưa công bố trận nào trong 20 ngày tới. Đường giữa tạm giữ các trận chung kết lớn đã qua.'; ?></p>
    </div>
    <a class="s182-base-red" href="<?php echo esc_url(s182_url('es-results')); ?>"><?php echo s182_icon('cup', 26); ?>Mọi kết quả</a>
    <div class="s182-lane-set">
        <h2 class="s182-lead-name">Đường trên: vừa xong</h2>
        <?php if ($near) : ?>
            <ol><?php foreach ($near as $i => $e) { echo s182_tower($e, $i + 1, 's182-lead-'); } ?></ol>
        <?php else : ?>
            <?php echo s182_none($past, 'Trang đang gom kết quả của 120 ngày qua, cần vài phút.'); ?>
        <?php endif; ?>
    </div>
    <div class="s182-lane-set">
        <h2 class="s182-centre-name">Đường giữa: <?php echo $next['items'] ? 'sắp đấu' : 'chung kết lớn'; ?></h2>
        <ol><?php foreach ($big as $i => $e) { echo s182_tower($e, $i + 1, 's182-centre-'); } ?></ol>
    </div>
    <div class="s182-lane-set">
        <h2 class="s182-bot-name">Đường dưới: đội thắng nhiều</h2>
        <ol><?php foreach ($teams as $i => $row) { echo s182_camp($row, $i + 1); } ?></ol>
    </div>
    <div class="s182-jungle-two">
        <p><b><?php echo count($past['items']); ?></b> loạt đấu đã có tỷ số trong <?php echo (int) ($past['days'] ?? 0); ?> ngày. Đội ở đường dưới chỉ tính các giải từ hạng B trở lên.</p>
        <a href="<?php echo esc_url(s182_url('es-teams')); ?>">Bảng thành tích đầy đủ</a>
    </div>
    <a class="s182-base-blue" href="<?php echo esc_url(s182_url('es-day')); ?>"><?php echo s182_icon('calendar', 26); ?>Lịch đấu</a>
</section>
<section class="s182-stretch">
    <header><h2>Bốn tháng giải đấu trên một trục</h2><a href="<?php echo esc_url(s182_url('es-leagues')); ?>">Danh sách giải</a></header>
    <?php echo s182_season_chart($past['items'], 9); ?>
</section>
<?php if ($reads = s182_posts(9)) : ?>
    <section class="s182-stretch s182-pathway">
        <header><h2>Bài nên đọc trước khi xem giải</h2><a href="<?php echo esc_url($read); ?>">Tất cả bài</a></header>
        <?php echo s182_post_grid($reads, 's182-order'); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s182-prose s182-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

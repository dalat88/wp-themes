<?php
defined('ABSPATH') || exit;

$trips = s114_trips(array(7, 5, 4, 9, 6, 1, 10, 2, 17), 6);
$first = null;
foreach ($trips as $t) {
    if ($first === null && (int) $t['league']['id'] !== 10) {
        $first = $t['items'][0];
    }
}
$first ??= $trips[0]['items'][0] ?? null;
$sum = array_sum(array_column($trips, 'all'));
?>
<section class="s114-depart">
    <div class="s114-envelope">
        <div class="s114-depart-say">
            <h1>Lịch thi đấu quốc tế</h1>
            <p><?php echo esc_html($sum ? $sum . ' trận đã có ngày giờ ở ' . count($trips) . ' giải đội tuyển và cúp châu lục. Tấm vé bên dưới là trận chính thức gần nhất.' : 'Nguồn chưa có trận quốc tế nào được xếp giờ.'); ?></p>
        </div>
        <?php echo $first ? s114_pass($first) : s114_gap('Quầy vé đang trống', 'Khi liên đoàn xếp lịch mới, vé sẽ hiện ở đây. Bạn vẫn xem được trận trong ngày ở trang lịch đấu.'); ?>
    </div>
</section>
<div class="s114-envelope s114-trips">
    <?php foreach ($trips as $t) : ?>
        <section class="s114-trip">
            <header>
                <h2><?php echo esc_html(s114_cup_name($t['league'])); ?></h2>
                <p>Còn <?php echo (int) $t['all']; ?> trận, từ <?php echo esc_html(s114_time('d/m/Y', $t['items'][0]['ts'])); ?> đến <?php echo esc_html(s114_time('d/m/Y', $t['last'])); ?>.</p>
                <?php if ($t['league']['url'] !== '') : ?>
                    <a class="s114-section-link" href="<?php echo esc_url($t['league']['url']); ?>">Cả chặng<?php echo s114_icon('go', 16); ?></a>
                <?php endif; ?>
            </header>
            <div class="s114-trip-list"><?php echo implode('', array_map('s114_ui_event', $t['items'])); ?></div>
        </section>
    <?php endforeach; ?>
    <p class="s114-trips-day"><a class="s114-button" href="<?php echo esc_url(s114_url('fixtures')); ?>">Xem mọi trận trong ngày hôm nay<?php echo s114_icon('go', 18); ?></a></p>
</div>
<?php if ($reads = s114_posts(8)) : ?>
    <section class="s114-belt">
        <div class="s114-envelope">
            <header class="s114-section-head"><h2>Hành lý mang theo</h2><a class="s114-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở hết tư liệu<?php echo s114_icon('go', 16); ?></a></header>
            <?php echo s114_post_grid($reads); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s114-prose s114-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

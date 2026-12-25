<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knou_keo_pool(), fn ($m) => (int) $m['ts'] > time()));
usort($pool, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$bands = knou_over_bands($pool);
$peak = $bands ? max(array_map('count', $bands)) : 1;
$lines = array_count_values(array_map(fn ($m) => (string) $m['odds']['ou'][0], array_merge(...array_values($bands))));
arsort($lines);
get_header();
?>
<div class="knou-container knou-desk">
    <header class="knou-cap">
        <div>
            <small>Kèo Nhà Cái Tài Xỉu &nbsp; / &nbsp; <?php echo esc_html(knou_date_label(knou_today())); ?></small>
            <h1 data-page-h1>Tài xỉu hôm nay nghiêng về đâu</h1>
        </div>
        <a href="<?php echo esc_url(knou_url('odds')); ?>">Bảng kèo 7 ngày ↗</a>
    </header>
    <?php if ($bands) : ?>
        <nav class="knou-scale" aria-label="Chọn nhóm theo khả năng về Tài">
            <?php foreach ($bands as $i => $rows) : ?>
                <a href="#band-<?php echo (int) $i; ?>"><strong><?php echo esc_html(KNOU_OVER_BANDS[$i][1]); ?></strong><i style="--portion:<?php echo (int) round(100 * count($rows) / $peak); ?>%"></i><span><?php echo count($rows); ?> trận</span></a>
            <?php endforeach; ?>
        </nav>
        <p class="knou-sash-note">Mỗi cột là số trận theo khả năng về Tài, tính từ giá Tài và Xỉu đã bỏ phần lời của nhà cái. <?php echo (int) reset($lines); ?> trên <?php echo array_sum($lines); ?> trận dùng mốc <?php echo esc_html((string) array_key_first($lines)); ?> bàn.</p>
        <?php foreach ($bands as $i => $rows) : ?>
            <section id="band-<?php echo (int) $i; ?>">
                <h2><?php echo esc_html(KNOU_OVER_BANDS[$i][2]); ?> <small><?php echo count($rows); ?> trận, khả năng về Tài <?php echo esc_html(mb_strtolower(KNOU_OVER_BANDS[$i][1])); ?></small></h2>
                <div class="knou-sheet"><?php knou_tiles(array_slice($rows, 0, 6), 'ou', 6); ?></div>
                <?php if (count($rows) > 6) : ?>
                    <details class="knou-sash-rest">
                        <summary>Xem thêm <?php echo count($rows) - 6; ?> trận</summary>
                        <div class="knou-sheet"><?php knou_tiles(array_slice($rows, 6), 'ou', count($rows)); ?></div>
                    </details>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    <?php else : ?>
        <?php echo knou_keo_board(); ?>
    <?php endif; ?>
<?php echo knou_intro('home'); ?>
</div>
<?php get_footer();

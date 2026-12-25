<?php
defined('ABSPATH') || exit;
$rows=utou_mk_next(48);
$sources=utou_mk_sources($rows);
get_header();
?>
<div class="utou-outer utou-desk">
<header class="utou-cap"><div><small>Nhà Cái Uy Tín Tài Xỉu &nbsp; / &nbsp; <?php echo esc_html(utou_date_label(utou_today('Ymd'))); ?></small><h2>Mốc tổng bàn thắng</h2></div><a href="<?php echo esc_url(utou_url('compare')); ?>">So sánh nguồn giá ↗</a></header>
<p class="utou-footnote"><b>18+</b> Giá tham khảo trong 48 giờ tới. Số liệu không xác nhận uy tín của nhà cái.</p>
<?php
$bands = utou_over_bands($rows);
$peak = $bands ? max(array_map('count', $bands)) : 1;
$lines = array_count_values(array_map(fn ($m) => (string) $m['odds']['ou'][0], array_merge(...array_values($bands))));
arsort($lines);
?>
<?php if ($bands) : ?>
    <nav class="utou-columns" aria-label="Chọn nhóm theo khả năng về Tài">
        <?php foreach ($bands as $i => $games) : ?>
            <a href="#band-<?php echo (int) $i; ?>"><b><?php echo esc_html(UTOU_OVER_BANDS[$i][1]); ?></b><i style="height:<?php echo max(4, (int) round(115 * count($games) / $peak)); ?>px"></i><span><?php echo count($games); ?> trận</span></a>
        <?php endforeach; ?>
    </nav>
    <p class="utou-zone-note">Mỗi cột là số trận theo khả năng về Tài, tính từ giá Tài và Xỉu đã bỏ phần lời của nhà cái. <?php echo (int) reset($lines); ?> trên <?php echo array_sum($lines); ?> trận dùng mốc <?php echo esc_html((string) array_key_first($lines)); ?> bàn.</p>
    <?php foreach ($bands as $i => $games) : ?>
        <section id="band-<?php echo (int) $i; ?>">
            <h3><?php echo esc_html(UTOU_OVER_BANDS[$i][2]); ?> <small><?php echo count($games); ?> trận</small></h3>
            <div class="utou-sheet"><?php utou_tiles(array_slice($games, 0, 6), 'ou', 6); ?></div>
            <?php if (count($games) > 6) : ?>
                <details class="utou-zone-rest">
                    <summary>Xem thêm <?php echo count($games) - 6; ?> trận</summary>
                    <div class="utou-sheet"><?php utou_tiles(array_slice($games, 6), 'ou', count($games)); ?></div>
                </details>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
<?php echo $rows?utou_card('Bảng tỷ lệ trong 48 giờ tới',utou_mk_table(array_slice($rows,0,12),utou_price_head(),'utou_price_row'),utou_url('odds')):utou_empty('Chưa có tỷ lệ trước trận.'); ?>
<?php echo utou_intro('home'); ?>
</div>
<?php get_footer();

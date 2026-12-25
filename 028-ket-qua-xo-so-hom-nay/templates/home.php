<?php
defined('ABSPATH') || exit;

$gates = array_map('s152_gate', array('mn', 'mt', 'mb'));
?>
<div class="s152-hall">
    <div class="s152-holder">
        <h1>Kết quả xổ số hôm nay <span><?php echo esc_html(mb_strtolower(s152_weekday(s152_day())) . ', ' . s152_time('d/m/Y')); ?></span></h1>
        <?php echo s152_live('track', s152_track($gates), s152_draw_zone()); ?>
    </div>
</div>
<div class="s152-holder">
    <?php echo s152_live('home', '<div class="s152-platforms">' . implode('', array_map('s152_platform', $gates)) . '</div>', s152_draw_zone()); ?>
    <section class="s152-service">
        <header>
            <h2>Chuyến điện toán sắp chạy</h2>
            <p>Bảy loại vé Vietlott, xếp theo giờ quay gần nhất.</p>
            <a class="s152-button" href="<?php echo esc_url(s152_url('vl-list')); ?>">Vietlott hôm nay</a>
            <a class="s152-button s152-button-thin" href="<?php echo esc_url(s152_url('lot-ticket')); ?>">Kiểm tra vé</a>
        </header>
        <?php echo s152_live('next', s152_departures()); ?>
    </section>
    <?php if ($reads = s152_posts(8)) : ?>
        <section class="s152-reading">
            <header>
                <h2>Đọc trong lúc chờ quay</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết</a>
            </header>
            <?php echo s152_post_grid($reads); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s152-prose s152-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

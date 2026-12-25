<?php
defined('ABSPATH') || exit;

$day = s112_fb_day(s112_day());
$hot = s112_fb_hot(400, S112_SITE['top_leagues']);
$n = s112_event_counts($day['items']);
$wait = s112_event_pick($day['items'], 'ns');
usort($wait, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$next = array_values(array_filter($wait, fn ($e) => $e['ts'] > time()));
$same = $next ? count(array_filter($next, fn ($e) => $e['ts'] === $next[0]['ts'])) : 0;
$lanes = s112_lanes($hot['items'], 10);
?>
<div class="s112-now">
    <h1>Lịch bóng đá hôm nay</h1>
    <p class="s112-now-next">
        <?php if ($next) : ?>
            Bóng lăn tiếp theo lúc <b><?php echo esc_html(s112_time('H:i', $next[0]['ts'])); ?></b> với <?php echo (int) $same; ?> trận cùng giờ. Còn <?php echo (int) $n['ns']; ?> trên <?php echo (int) $n['all']; ?> trận chưa đá.
        <?php elseif ($n['all']) : ?>
            Cả <?php echo (int) $n['all']; ?> trận trong ngày đã bắt đầu. Trận kế tiếp nằm ở lịch ngày mai.
        <?php else : ?>
            Lịch hôm nay đang trống, nguồn chưa trả về trận nào.
        <?php endif; ?>
    </p>
    <p class="s112-now-move">
        <button type="button" data-slide="-1" aria-label="Lùi trục giờ"><?php echo s112_icon('left', 20); ?></button>
        <button type="button" data-slide="1" aria-label="Tiến trục giờ"><?php echo s112_icon('right', 20); ?></button>
        <a class="s112-button" href="<?php echo esc_url(s112_url('fixtures')); ?>">Đủ trận theo giải</a>
    </p>
</div>
<?php echo s112_live('axis', $day['items'] ? s112_axis($day['items'], 5) : '<div class="s112-outer">' . s112_state($day, 'Hôm nay trục giờ để trống. Các giải lớn đá lại trong những ngày tới, xem ngay bên dưới.') . '</div>'); ?>
<?php if ($lanes !== '') : ?>
    <section class="s112-lanes">
        <header class="s112-sash-head"><h2>Giải lớn, những ngày tới</h2><a class="s112-section-link" href="<?php echo esc_url(s112_url('leagues')); ?>">Tất cả giải<?php echo s112_icon('go', 16); ?></a></header>
        <?php echo $lanes; ?>
    </section>
<?php endif; ?>
<?php if ($reads = s112_posts(8)) : ?>
    <section class="s112-reads">
        <header class="s112-sash-head"><h2>Đọc trong lúc chờ bóng lăn</h2><a class="s112-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài<?php echo s112_icon('go', 16); ?></a></header>
        <?php echo s112_post_grid($reads, 's112-pieces-run'); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s112-prose s112-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

$pool = s217_pool(-1, 3);
$seasons = array_map('s217_fb_league', array(7, 5, 24));
$open = fn ($e) => in_array($e['state'], array('ns', 'live'), true);
$cups = array_merge(array_filter($pool['items'], fn ($e) => in_array((int) $e['league']['id'], S217_CUPS, true)), ...array_column($seasons, 'items'));
$cups = array_values(array_column($cups, null, 'id'));
usort($cups, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$ahead = array_values(array_filter($cups, $open));
$main = $ahead[0] ?? null;
$near = array_values(array_filter($pool['items'], fn ($e) => $open($e) && (!$main || $e['id'] !== $main['id'])));
$past = array_reverse(s217_event_pick($pool['items'], 'ft'));
$viet = array_values(array_filter($cups, fn ($e) => in_array('Việt Nam', array($e['home']['name'], $e['away']['name']), true) && ($open($e) || $e['home']['score'] !== '')));
$viet = array_slice($viet, -7);
$gates = s217_gates($seasons);
?>
<div class="s217-container">
    <div class="s217-pass">
        <section class="s217-pass-left">
            <h1>Lịch bóng đá quốc tế</h1>
            <?php if ($main) : ?>
                <p class="s217-pass-say">Trận chính thức gần nhất của các đội tuyển</p>
                <?php echo s217_identity($main) . s217_code_lines($main); ?>
            <?php else : ?>
                <?php echo s217_state(s217_list(array(), $pool), 'Chưa giải chính thức nào có trận sắp tới.'); ?>
            <?php endif; ?>
        </section>
        <section class="s217-pass-right">
            <h2><?php echo count($ahead) > 1 ? 'Những chuyến tiếp theo' : 'Trang chờ đóng dấu'; ?></h2>
            <?php if (count($ahead) > 1) : ?>
                <div class="s217-seals"><?php echo implode('', array_map('s217_seal', array_slice($ahead, 1, 6))); ?></div>
            <?php else : ?>
                <p>Chưa có trận nào được xếp lịch thêm.</p>
            <?php endif; ?>
        </section>
    </div>
    <?php if ($viet) : ?>
        <section class="s217-section">
            <div class="s217-section-head"><h2 class="s217-section-title">Hành trình của tuyển Việt Nam</h2></div>
            <ol class="s217-breadcrumb"><?php echo s217_trail($viet, 'Việt Nam'); ?></ol>
        </section>
    <?php endif; ?>
    <?php if ($gates !== '') : ?>
        <section class="s217-section">
            <div class="s217-section-head"><h2 class="s217-section-title">Cửa khẩu sắp mở</h2></div>
            <ul class="s217-gates"><?php echo $gates; ?></ul>
        </section>
    <?php endif; ?>
    <div class="s217-ledger">
        <section>
            <h2>Từ nay tới <?php echo s217_time('d/m', s217_day_ts(s217_day(3))); ?></h2>
            <?php echo $near ? '<div class="s217-seals">' . implode('', array_map('s217_seal', array_slice($near, 0, 6))) . '</div>' : '<p>Không đội tuyển nào ra sân trong ba ngày tới.</p>'; ?>
            <a class="s217-section-link" href="<?php echo esc_url(s217_url('pool-next')); ?>">Lịch bảy ngày<?php echo s217_icon('go', 16); ?></a>
        </section>
        <section>
            <h2>Vừa đóng dấu</h2>
            <?php echo $past ? '<div class="s217-seals">' . implode('', array_map('s217_seal', array_slice($past, 0, 6))) . '</div>' : '<p>Từ hôm qua tới giờ chưa có trận đội tuyển nào kết thúc.</p>'; ?>
            <a class="s217-section-link" href="<?php echo esc_url(s217_url('pool-done')); ?>">Kết quả trong tuần<?php echo s217_icon('go', 16); ?></a>
        </section>
    </div>
</div>
<?php echo s217_posts_zone('Sổ ghi chuyến đi', 4); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s217-prose s217-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

$today = s187_es_day(s187_day());
$n = s187_event_counts($today['items']);
$next = s187_es_next(60, 8);
$soon = array_values(array_filter($next['items'], fn ($e) => s187_time('Y-m-d', $e['ts']) > s187_day()));
$past = s187_es_past(600);
$open = array_merge(s187_event_pick($today['items'], 'live'), array_filter($today['items'], fn ($e) => $e['state'] === 'ns'), $soon, $past['items']);
$lead = $open[0] ?? null;
$rest = array_values(array_filter($today['items'], fn ($e) => !$lead || $e['id'] !== $lead['id']));
$shards = array_slice(array_values(array_filter($past['items'], fn ($e) => s187_time('Y-m-d', $e['ts']) < s187_day())), 0, 8);
$rank = s187_es_rank($past['items'], 8);
?>
<section class="s187-spread">
    <div class="s187-spread-say">
        <h1>Valorant hôm nay<?php echo $n['all'] ? ', ' . (int) $n['all'] . ' trận' : ' không có trận'; ?></h1>
        <p><?php echo $n['all'] ? (int) $n['live'] . ' đang đấu, ' . (int) $n['ns'] . ' chờ giờ, ' . (int) $n['ft'] . ' đã xong. Giờ Việt Nam.' : 'Nguồn chưa xếp cặp nào cho hôm nay. Mảng lớn bên dưới là trận gần nhất chúng tôi có.'; ?></p>
    </div>
    <div class="s187-running-zone" id="s187-opening" data-live><?php echo $lead ? s187_crash($lead) : s187_none($today, 'Nguồn chưa trả về trận Valorant nào.'); ?></div>
</section>
<?php if ($rest) : ?>
    <section class="s187-pile">
        <h2>Những cú va khác trong ngày</h2>
        <div class="s187-running-zone" id="s187-rest" data-live><div class="s187-pile-list"><?php echo implode('', array_map('s187_ui_event', $rest)); ?></div><?php echo s187_stamp($today); ?></div>
    </section>
<?php endif; ?>
<section class="s187-ahead">
    <header><h2>Ngày tới</h2><a href="<?php echo esc_url(s187_url('es-day')); ?>">Lịch Valorant từng ngày</a></header>
    <?php echo $soon ? '<div class="s187-slants">' . s187_slants($soon, 3) . '</div>' : s187_gap('Chưa có lịch mới', 'Tám ngày tới nguồn chưa có cặp đấu Valorant nào.'); ?>
</section>
<?php if ($shards) : ?>
    <section class="s187-broken">
        <header><h2>Vừa ngã ngũ</h2><a href="<?php echo esc_url(s187_url('es-results')); ?>">Mọi kết quả Valorant</a></header>
        <div class="s187-shards"><?php echo implode('', array_map('s187_shard', $shards)); ?></div>
    </section>
<?php endif; ?>
<?php if ($rank) : ?>
    <section class="s187-climb">
        <div class="s187-climb-say"><h2>Bậc thang số loạt thắng</h2><p>Đếm từ <?php echo count($past['items']); ?> loạt đấu đã lưu, gộp mọi giải lớn nhỏ. <a href="<?php echo esc_url(s187_url('es-teams')); ?>">Bảng đủ các đội</a></p></div>
        <?php echo s187_stairs($rank); ?>
    </section>
<?php endif; ?>
<?php if ($reads = s187_posts(7)) : ?>
    <section class="s187-huddle">
        <header><h2>Hiểu thêm một round</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài Valorant</a></header>
        <div class="s187-shouts"><?php echo implode('', array_map('s187_ui_post', $reads)); ?></div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s187-prose s187-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

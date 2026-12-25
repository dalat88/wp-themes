<?php
defined('ABSPATH') || exit;

$today = s189_es_day(s189_day());
$n = s189_event_counts($today['items']);
$next = s189_es_next(40, 12);
$wait = array_values(array_filter($next['items'], fn ($e) => $e['state'] === 'ns' && $e['ts'] > time()));
$live = s189_event_pick($today['items'], 'live');
$deck = array_merge($live, $wait);
$past = s189_es_past(400);
$rank = s189_es_rank($past['items'], 5);
$first = $deck[0] ?? ($past['items'][0] ?? null);
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s189-stage-five">
    <div class="s189-stage-say">
        <h1><?php echo $n['all'] ? 'Mobile Legends hôm nay, ' . (int) $n['all'] . ' trận' : 'Mobile Legends, hôm nay nghỉ'; ?></h1>
        <p><?php echo $n['all'] ? (int) $n['live'] . ' đang đánh, ' . (int) $n['ns'] . ' chờ giờ, ' . (int) $n['ft'] . ' đã xong.' : ($wait ? 'Nguồn không có trận MLBB nào trong hôm nay. Lượt đánh tới là ' . esc_html(s189_time('H:i', $wait[0]['ts']) . ' ngày ' . s189_time('d/m', $wait[0]['ts'])) . '.' : 'Nguồn chưa có trận MLBB nào cho hôm nay và mười hai ngày tới.'); ?></p>
        <?php if ($first) : ?>
            <div class="s189-onlive-zone s189-stage-next" id="s189-leading" data-live><?php echo s189_ui_event($first); ?></div>
        <?php endif; ?>
    </div>
    <div class="s189-stage-team">
        <?php if ($rank) : ?>
            <h2>Năm đội thắng nhiều nhất</h2>
            <?php echo s189_five($rank); ?>
            <p>Đếm từ <?php echo count($past['items']); ?> trận đã lưu. <a href="<?php echo esc_url(s189_url('es-teams')); ?>">Các đội còn lại</a></p>
        <?php else : ?>
            <?php echo s189_gap('Chưa đủ kết quả', 'Trang đang gom các trận MLBB cũ. Năm đội sẽ hiện khi có số liệu.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php echo s189_road(); ?>
<section class="s189-run">
    <header><h2>Thẻ trận sắp tới</h2><a href="<?php echo esc_url(s189_url('es-day')); ?>">Lịch theo ngày</a></header>
    <div class="s189-onlive-zone" id="s189-deck" data-live>
        <?php echo $deck ? '<div class="s189-swipe-row" tabindex="0" role="region" aria-label="Trận MLBB sắp tới">' . implode('', array_map('s189_ui_event', array_slice($deck, 0, 20))) . '</div>' : s189_none($next, 'Chưa có lịch MLBB mới. Kết quả gần đây nằm ngay bên dưới.'); ?>
        <?php echo s189_stamp($today); ?>
    </div>
</section>
<?php if ($past['items']) : ?>
    <section class="s189-run">
        <header><h2>Từng giải, vuốt ngang</h2><a href="<?php echo esc_url(s189_url('es-results')); ?>">Mọi kết quả MLBB</a></header>
        <?php echo s189_lanes($past['items'], 4); ?>
    </section>
<?php endif; ?>
<?php if ($reads = s189_posts(5)) : ?>
    <section class="s189-run">
        <header><h2>Đọc giữa hai ván</h2><a href="<?php echo esc_url($read); ?>">Cả tủ bài</a></header>
        <div class="s189-hand"><?php echo implode('', array_map('s189_ui_post', $reads)); ?></div>
        <ul class="s189-selections">
            <?php foreach (s189_post_cats() as $cat) : ?>
                <li><a href="<?php echo esc_url($cat['url']); ?>"><?php echo esc_html($cat['name']); ?> <span><?php echo (int) $cat['count']; ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s189-prose s189-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

$today = s178_sp_day(s178_day());
$near = s178_sp_span(-1, 1);
$n = s178_event_counts($today['items']);
$live = s178_event_pick($near['items'], 'live');
$done = array_reverse(s178_event_pick($near['items'], 'ft'));
$next = array_values(array_filter(s178_event_pick($near['items'], 'ns'), fn ($e) => $e['ts'] > time()));
usort($next, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$runs = s178_run_chart($done);
$news = (string) get_permalink((int) get_option('page_for_posts'));
$cats = s178_post_cats();
$posts = array_merge(...array_map(fn ($c) => s178_posts(1, $c['slug']), $cats), ...array_map(fn ($c) => s178_posts(1, $c['slug'], 1), $cats));
?>
<section class="s178-park">
    <svg class="s178-park-art" viewBox="0 0 1240 660" aria-hidden="true" preserveAspectRatio="none">
        <path class="s178-park-grass" d="M620 590L-1380 -1700H2620z"/>
        <path class="s178-park-cut" d="M620 590L170 74Q620 -330 1070 74z"/>
        <path class="s178-park-dirt" d="M620 632L250 208Q620 -150 990 208z"/>
        <path class="s178-park-grass" d="M620 158L812 332 620 546 428 332z"/>
        <path class="s178-park-chalk" d="M620 590L-1380 -1700M620 590L2620 -1700"/>
        <ellipse class="s178-park-dirt" cx="620" cy="588" rx="72" ry="66"/>
        <ellipse class="s178-park-dirt" cx="620" cy="338" rx="158" ry="104"/>
    </svg>
    <div class="s178-park-mound">
        <h1>Bóng chày hôm nay</h1>
        <p><?php echo $n['all'] ? esc_html($n['all'] . ' trận ngày ' . s178_time('d/m') . ', giờ Việt Nam') : 'Chưa có trận trong ngày này'; ?></p>
    </div>
    <a class="s178-base s178-base-one" href="<?php echo esc_url(s178_view_link('sport-day')); ?>"><b><?php echo $n['ns'] + $n['live']; ?></b><span>Gôn một<em>Trận chưa xong</em></span></a>
    <a class="s178-base s178-base-two" href="<?php echo esc_url(s178_view_link('sport-done')); ?>"><b><?php echo count($done); ?></b><span>Gôn hai<em>Kết quả gần đây</em></span></a>
    <a class="s178-base s178-base-three" href="<?php echo esc_url(s178_view_link('sport-stats')); ?>"><b><?php echo count(s178_event_groups($near['items'])); ?></b><span>Gôn ba<em>Giải có số liệu</em></span></a>
    <?php if ($posts) : ?>
        <a class="s178-base s178-base-home" href="<?php echo esc_url($news); ?>"><b><?php echo (int) wp_count_posts()->publish; ?></b><span>Gôn nhà<em>Bài để đọc</em></span></a>
    <?php else : ?>
        <a class="s178-base s178-base-home" href="<?php echo esc_url(s178_view_link('sport-day')); ?>"><b><?php echo $n['all']; ?></b><span>Gôn nhà<em>Trận hôm nay</em></span></a>
    <?php endif; ?>
</section>
<?php ob_start(); ?>
<div class="s178-container s178-sheet">
    <section>
        <header class="s178-sheet-head"><h2><?php echo $live ? 'Đang đánh và vừa xong' : 'Bảng điểm chín hiệp'; ?></h2><p>Đội khách đánh trước nên nằm dòng trên. Số đỏ là hiệp có điểm.</p></header>
        <?php $boxes = array_slice(array_merge($live, $done), 0, 10); ?>
        <?php echo $boxes ? '<div class="s178-sheet-cols">' . implode('', array_map('s178_ui_event', $boxes)) . '</div>' : s178_none($near, 'Nguồn chưa có trận nào kết thúc quanh hôm nay.'); ?>
        <a class="s178-extra" href="<?php echo esc_url(s178_view_link('sport-done')); ?>">Toàn bộ kết quả</a>
    </section>
    <aside class="s178-sheet-next">
        <h2>Trận kế tiếp</h2>
        <?php if ($next) : ?>
            <?php foreach (array_slice($next, 0, 9) as $e) : ?>
                <p><b><?php echo esc_html(s178_time('H:i', $e['ts'])); ?></b><span><?php echo esc_html($e['away']['name'] . ' tới sân ' . $e['home']['name']); ?><small><?php echo esc_html($e['league']['name'] . ', ' . s178_time('d/m', $e['ts'])); ?></small></span></p>
            <?php endforeach; ?>
        <?php else : ?>
            <?php echo s178_none($near, 'Chưa có lịch cho trận sau.'); ?>
        <?php endif; ?>
        <?php echo s178_stamp($near); ?>
    </aside>
</div>
<?php echo s178_live('sheet', (string) ob_get_clean()); ?>
<?php if ($runs['html'] !== '') : ?>
    <section class="s178-night">
        <div class="s178-container">
            <div>
                <h2>Hiệp <?php echo (int) $runs['top']; ?> đang nhiều điểm nhất</h2>
                <p>Cộng cả hai đội trong <?php echo (int) $runs['games']; ?> trận đã xong từ hôm qua, hiệp này có <?php echo (int) $runs['runs']; ?> điểm. Mỗi quả bóng là một lần người chạy về tới gôn nhà.</p>
                <p><a href="<?php echo esc_url(s178_view_link('sport-stats')); ?>">Xem tổng theo giải</a></p>
            </div>
            <?php echo $runs['html']; ?>
        </div>
    </section>
<?php endif; ?>
<?php if ($posts) : ?>
    <div class="s178-container s178-album">
        <?php echo s178_section('Bộ thẻ học xem bóng chày', s178_post_grid(array_slice($posts, 0, 8)), $news, 'Lật cả bộ'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s178-prose s178-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

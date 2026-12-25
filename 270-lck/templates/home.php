<?php
defined('ABSPATH') || exit;

$next = s183_es_next(6, 20);
$past = s183_es_past(200);
$last = $past['items'][0] ?? null;
$road = array_reverse(array_slice(array_values(array_filter($past['items'], fn ($e) => preg_match('/play/i', (string) $e['stage']))), 0, 13));
$rank = s183_es_rank($past['items'], 10);
$groups = array();
foreach ($past['items'] as $e) {
    if (!preg_match('/play/i', (string) $e['stage'])) {
        $groups[s183_round_vi(array('round' => '') + $e)][] = $e;
    }
}
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s183-opened">
    <div class="s183-opened-word">
        <h1><span>LCK</span> <?php echo $next['items'] ? 'lịch đấu và kết quả' : 'đang giữa hai mùa giải'; ?></h1>
        <p><?php echo $next['items'] ? 'Giờ dưới đây là giờ Việt Nam.' : 'Nguồn chưa có trận LCK nào trong 20 ngày tới. Trang này giữ kết quả mùa vừa rồi cho tới khi lịch mới được công bố.'; ?></p>
        <p class="s183-opened-links"><a href="<?php echo esc_url(s183_url('es-results')); ?>">Mọi kết quả</a><a href="<?php echo esc_url(s183_url('es-day')); ?>">Lịch từng ngày</a></p>
    </div>
    <?php if ($next['items']) : ?>
        <div class="s183-opened-next s183-onlive-zone" id="s183-following" data-live><?php echo implode('', array_map('s183_ui_event', $next['items'])); ?></div>
    <?php elseif ($last) : ?>
        <?php echo s183_event_open($last, 's183-opened-last'); ?>
        <span class="s183-opened-round"><?php echo esc_html(s183_round_vi($last) . ' ' . $last['season']); ?></span>
        <span class="s183-opened-pair"><b><?php echo esc_html((string) $last['home']['score']); ?></b><span><?php echo esc_html($last['home']['name']); ?></span></span>
        <span class="s183-opened-pair"><b><?php echo esc_html((string) $last['away']['score']); ?></b><span><?php echo esc_html($last['away']['name']); ?></span></span>
        <time datetime="<?php echo esc_attr(s183_time('c', $last['ts'])); ?>"><?php echo esc_html($last['format'] . ', ' . s183_time('H:i d/m/Y', $last['ts'])); ?></time>
        <?php echo s183_event_close($last); ?>
    <?php else : ?>
        <?php echo s183_none($past, 'Trang đang gom kết quả mùa trước, cần vài phút.'); ?>
    <?php endif; ?>
</section>
<?php if ($road) : ?>
<section class="s183-road">
    <h2>Từ play-in tới trận cuối</h2>
    <ol><?php echo implode('', array_map('s183_pillar', $road)); ?></ol>
</section>
<?php endif; ?>
<?php if ($rank) : ?>
<section class="s183-standing">
    <div class="s183-standing-say">
        <h2>Ai thắng nhiều loạt nhất</h2>
        <p>Đếm từ <?php echo count($past['items']); ?> loạt đấu nguồn còn lưu, tính từ <?php echo esc_html(s183_time('d/m/Y', min(array_column($past['items'], 'ts')))); ?>. Đây không phải bảng điểm chính thức của giải.</p>
        <a href="<?php echo esc_url(s183_url('es-teams')); ?>">Xem hiệu số ván</a>
    </div>
    <?php echo s183_ladder($rank); ?>
</section>
<?php endif; ?>
<?php if ($groups) : ?>
<section class="s183-halves">
    <?php foreach (array_slice($groups, 0, 2, true) as $name => $items) : ?>
        <div>
            <h2><?php echo esc_html($name); ?></h2>
            <?php echo implode('', array_map('s183_ui_event', array_slice($items, 0, 5))); ?>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>
<?php if ($reads = s183_posts(7)) : ?>
    <section class="s183-reading">
        <header><h2>Hiểu LCK trước mùa mới</h2><a href="<?php echo esc_url($read); ?>">Tất cả bài viết</a></header>
        <?php echo s183_post_grid($reads, 's183-slabs'); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s183-prose s183-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

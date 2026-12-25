<?php
defined('ABSPATH') || exit;

$today = s181_es_day(s181_day());
$next = s181_es_span(1, 7);
$past = s181_es_past(600);
$n = s181_event_counts($today['items']);
$screens = s181_screens($today['items'], $next['items'], $past['items']);
$big = array_slice(array_values(array_filter($past['items'], fn ($e) => $e['hot'] >= 4)), 0, 12);
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<div class="s181-airing-zone s181-wall" id="s181-wall" data-live>
    <section class="s181-monitor s181-monitor-desk">
        <h1>Esports hôm nay, <?php echo esc_html(mb_strtolower(s181_weekday(s181_day())) . ' ' . s181_time('d/m')); ?></h1>
        <p class="s181-desk-count"><span><b><?php echo $n['live']; ?></b> đang đấu</span><span><b><?php echo $n['ns']; ?></b> sắp đấu</span><span><b><?php echo $n['ft']; ?></b> đã xong</span></p>
        <p class="s181-desk-links"><a class="s181-button" href="<?php echo esc_url(s181_url('es-day')); ?>">Mở lịch cả ngày</a><a href="<?php echo esc_url(s181_url('es-results')); ?>">Kết quả mười ngày</a></p>
        <?php echo $today['items'] ? s181_stamp($today) : s181_state($today, 'Hôm nay không bộ môn nào có trận trong nguồn.'); ?>
    </section>
    <?php
    foreach ($screens as $i => $s) {
        echo s181_screen($s, $i === 0 ? 6 : 3, $i === 0 ? 'big' : 'small');
    }
    ?>
</div>
<?php if ($big) : ?>
<section class="s181-tape">
    <header class="s181-belt-head"><h2>Băng ghi các giải hạng S và A</h2><a href="<?php echo esc_url(s181_url('es-results')); ?>">Xem mọi kết quả</a></header>
    <div class="s181-tape-run" tabindex="0" role="group" aria-label="Kết quả giải lớn, cuộn ngang"><?php echo implode('', array_map('s181_ui_event', $big)); ?></div>
</section>
<?php endif; ?>
<?php if (s181_posts(1)) : ?>
    <section class="s181-lesson">
        <header class="s181-belt-head"><h2>Lịch phát bài đọc</h2><a href="<?php echo esc_url($read); ?>">Mở góc đọc</a></header>
        <?php foreach (s181_post_cats() as $c) : ?>
            <div class="s181-lesson-row">
                <h3><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a></h3>
                <?php echo s181_post_grid(s181_posts(3, $c['slug']), 's181-lesson-cells'); ?>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s181-prose s181-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

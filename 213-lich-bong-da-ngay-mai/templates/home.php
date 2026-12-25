<?php
defined('ABSPATH') || exit;

$day = s113_day(1);
$list = s113_fb_day($day);
$first = s113_first_up($list['items']);
$big = s113_fb_hot(400, S113_SITE['top_leagues']);
$after = array_values(array_filter($big['items'], fn ($e) => $e['ts'] >= s113_day_ts(s113_day(2))));
usort($after, fn ($a, $b) => $b['hot'] <=> $a['hot']);
$after = array_slice($after, 0, 8);
usort($after, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$n = count($list['items']);
?>
<section class="s113-dawn">
    <svg class="s113-sun" viewBox="0 0 400 200" aria-hidden="true"><circle cx="200" cy="200" r="198"/><circle cx="200" cy="200" r="150"/><circle cx="200" cy="200" r="104"/></svg>
    <div class="s113-dawn-in">
        <h1>Lịch bóng đá ngày mai</h1>
        <p class="s113-dawn-day"><?php echo esc_html(s113_weekday($day) . ', ' . s113_time('d/m/Y', s113_day_ts($day)) . ($n ? ' có ' . $n . ' trận' : '')); ?></p>
        <?php if ($first) : ?>
            <div class="s113-dawn-first">
                <?php echo s113_countdown($first['ts'], $first['ts'] > time() ? 'Trận đầu tiên bắt đầu sau' : 'Trận đầu tiên đã bắt đầu'); ?>
                <?php echo s113_ui_event($first); ?>
            </div>
        <?php else : ?>
            <p class="s113-dawn-none">Nguồn chưa xếp trận nào cho ngày mai.</p>
        <?php endif; ?>
    </div>
</section>
<?php echo $list['items'] ? s113_skies($list['items'], 8) : '<div class="s113-holder">' . s113_state($list, 'Ngày mai chưa có trận trong nguồn. Các trận lớn gần nhất nằm ở phần dưới.') . '</div>'; ?>
<div class="s113-after">
    <section class="s113-after-games">
        <h2>Sau ngày mai còn gì</h2>
        <?php echo $after ? s113_by_day($after) : s113_none($big, 'Các giải lớn chưa có trận mới trong những ngày tới.'); ?>
        <p class="s113-sky-more"><a href="<?php echo esc_url(s113_url('fixtures')); ?>">Xem lịch cả tuần<?php echo s113_icon('go', 16); ?></a></p>
    </section>
    <?php if ($reads = s113_posts(6)) : ?>
        <section class="s113-after-read">
            <h2>Đọc trước khi ngủ</h2>
            <?php echo s113_post_grid($reads, 's113-articles-slim'); ?>
            <p class="s113-sky-more"><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết<?php echo s113_icon('go', 16); ?></a></p>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s113-prose s113-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

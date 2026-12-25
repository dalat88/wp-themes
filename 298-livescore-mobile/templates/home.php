<?php
defined('ABSPATH') || exit;

$day = s107_fb_day(s107_day());
$live = s107_fb_live();
$hot = s107_fb_hot(10);
$count = s107_event_counts($day['items']);
$now = $live['items'];
usort($now, fn ($a, $b) => $b['hot'] <=> $a['hot']);
$cards = array_slice(array_merge(array_slice($now, 0, 4), s107_event_pick($hot['items'], 'ns')), 0, 8);
$table = s107_fb_table(S107_SITE['top_leagues'][0]);
?>
<div class="s107-showroom">
    <header class="s107-hello">
        <p><?php echo esc_html(s107_weekday(s107_day()) . ', ' . s107_time('d/m')); ?></p>
        <h1>Livescore mobile</h1>
    </header>
    <?php
    echo s107_stories(s107_top_leagues(), $day['items']);
    echo s107_live('phone', ($cards ? s107_swipe($cards) : s107_none($hot, 'Chưa có trận nào để bỏ túi.'))
        . s107_apps()
        . '<section class="s107-inbox"><header><h2>Trận hôm nay</h2><p>' . esc_html($count['live'] . ' đang đá, ' . $count['ns'] . ' chờ, ' . $count['ft'] . ' xong') . '</p></header>' . ($day['items'] ? s107_inbox($day['items']) : s107_state($day, 'Hộp trận hôm nay trống.')) . '</section>' . s107_stamp($day));
    ?>
    <p class="s107-showroom-all"><a class="s107-button" href="<?php echo esc_url(s107_url('fixtures')); ?>">Mở đủ <?php echo esc_html((string) $count['all']); ?> trận</a></p>
    <section class="s107-mini">
        <header><h2><?php echo esc_html($table['league']['name']); ?></h2><a href="<?php echo esc_url(s107_url('standings')); ?>">Bảng điểm</a></header>
        <?php echo $table['items'] ? s107_rank_table($table['items'][0], (int) $table['league']['id'], 6, false) : s107_state($table, 'Giải chưa có bảng điểm.'); ?>
    </section>
    <?php if ($reads = s107_posts(5)) : ?>
        <aside class="s107-tray">
            <header><h2>Kiến thức dùng máy</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài</a></header>
            <?php echo s107_post_grid($reads); ?>
        </aside>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s107-prose s107-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

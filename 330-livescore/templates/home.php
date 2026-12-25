<?php
defined('ABSPATH') || exit;

$day = s101_fb_day(s101_day());
$live = s101_fb_live();
$hot = s101_fb_hot(7);
$table = s101_fb_table(S101_SITE['top_leagues'][0]);
$n = s101_event_counts($day['items']);
?>
<section class="s101-showcase">
    <div class="s101-container">
        <div class="s101-showcase-say">
            <h1>Livescore bóng đá <span><?php echo esc_html(mb_strtolower(s101_weekday(s101_day())) . ' ' . s101_time('d/m')); ?></span></h1>
            <p><b><?php echo count($live['items']); ?></b> trận đang đá <b><?php echo $n['ns']; ?></b> trận sắp đá <b><?php echo $n['ft']; ?></b> trận đã xong</p>
        </div>
        <?php echo s101_pulse($day['items']); ?>
    </div>
</section>
<div class="s101-desk">
    <aside class="s101-desk-left" aria-label="Giải đấu">
        <h2>Giải lớn</h2>
        <ul class="s101-chosenset">
            <?php foreach (s101_top_leagues() as $l) : ?>
                <li><a href="<?php echo esc_url($l['url']); ?>"><?php echo s101_league_mark($l); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
            <?php endforeach; ?>
        </ul>
        <a class="s101-section-link" href="<?php echo esc_url(s101_url('leagues')); ?>">Mọi giải<?php echo s101_icon('go', 16); ?></a>
    </aside>
    <div class="s101-desk-mid">
        <?php
        echo s101_day_nav(s101_view_key('fixtures'), s101_day(), -1, 5);
        echo s101_live('home', s101_stamp($day) . s101_board($day, 'Hôm nay nguồn không xếp trận nào.', 12, false));
        echo '<p class="s101-others"><a class="s101-button" href="' . esc_url(s101_url('fixtures')) . '">Xem đủ ' . count($day['items']) . ' trận hôm nay</a></p>';
        ?>
    </div>
    <aside class="s101-desk-right" aria-label="Thông tin thêm">
        <?php
        echo s101_section('Đáng chờ', $hot['items'] ? '<div class="s101-cluster">' . implode('', array_map('s101_ui_event', $hot['items'])) . '</div>' : s101_state($hot, 'Chưa có trận nổi bật nào.'));
        echo s101_section($table['league']['name'], $table['items'] ? '<div class="s101-cluster">' . s101_rank_table($table['items'][0], 0, 8, false) . '</div>' : s101_state($table, 'Chưa có thứ hạng.'), s101_url('standings'), 'Đủ bảng');
        ?>
    </aside>
</div>
<?php if ($reads = s101_posts(6)) : ?>
    <div class="s101-container s101-homeside-read">
        <?php echo s101_section('Đọc bảng tỷ số cho đúng', s101_post_grid($reads), (string) get_permalink((int) get_option('page_for_posts')), 'Mọi bài'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s101-prose s101-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

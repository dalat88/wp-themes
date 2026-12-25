<?php
defined('ABSPATH') || exit;

$day = s106_fb_day(s106_day());
$live = s106_fb_live();
$hot = s106_fb_hot(12);
$hours = s106_hours($day['items']);
$now = $live['items'];
usort($now, fn ($a, $b) => $b['hot'] <=> $a['hot']);
$near = array_slice(array_merge($now, s106_event_pick($hot['items'], 'ns')), 0, 4);
$clip = s106_videos('live', 4);
$table = s106_fb_table(S106_SITE['top_leagues'][0]);
$sky = '<section class="s106-sky"><div class="s106-sky-dome">' . s106_arc($hours) . '<div class="s106-sky-say"><p class="s106-sky-time">' . esc_html(s106_time('H:i')) . '</p><h1>Livescore 24h</h1><p>' . esc_html(s106_weekday(s106_day()) . ' ' . s106_time('d/m') . ', ' . count($day['items']) . ' trận trong ngày, ' . count($now) . ' trận đang đá') . '</p></div></div>'
    . '<div class="s106-sky-near"><h2>' . ($now ? 'Kim đang chỉ vào' : 'Kim sắp chỉ tới') . '</h2>' . ($near ? '<div class="s106-sky-row">' . implode('', array_map('s106_ui_event', $near)) . '</div>' : s106_none($hot, 'Chưa có trận nào gần giờ này.')) . '</div></section>';
echo s106_live('watch', $sky . ($day['items'] ? s106_shifts($hours) : s106_state($day, 'Hôm nay không ca nào có trận.')) . '<div class="s106-casing">' . s106_stamp($day) . '</div>');
?>
<div class="s106-casing s106-break">
    <section>
        <header><h2><?php echo esc_html($table['league']['name']); ?></h2><a href="<?php echo esc_url(s106_url('standings')); ?>">Thứ hạng đầy đủ</a></header>
        <?php echo $table['items'] ? s106_rank_table($table['items'][0], (int) $table['league']['id'], 8, false) : s106_state($table, 'Giải chưa có thứ hạng.'); ?>
    </section>
    <section>
        <header><h2>Lỡ ca thì xem lại</h2><a href="<?php echo esc_url(s106_url('video')); ?>">Mọi video</a></header>
        <?php echo s106_video_grid($clip, 'Nguồn chưa có video mới.'); ?>
    </section>
</div>
<?php if ($reads = s106_posts(6)) : ?>
    <section class="s106-casing s106-night">
        <h2>Đọc trong lúc chờ ca sau</h2>
        <?php echo s106_post_grid($reads); ?>
        <p><a class="s106-button" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Vào góc đọc</a></p>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s106-prose s106-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

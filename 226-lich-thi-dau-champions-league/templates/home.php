<?php
defined('ABSPATH') || exit;

$season = s116_fb_league(2);
$rounds = s116_fb_rounds($season['items']);
$now = $rounds ? s116_fb_round_now($rounds) : '';
$next = s116_event_pick($season['items'], 'ns');
$live = s116_event_pick($season['items'], 'live');
$star = $live[0] ?? ($next[0] ?? null);
$table = s116_fb_table(2);
$videos = s116_videos('all', 3, 'champions league|cúp c1|c1 châu âu');
$side = fn (array $t) => '<div>' . s116_logo($t, 76) . '<strong>' . esc_html($t['name']) . '</strong></div>';
?>
<section class="s116-stage">
    <div class="s116-curtain s116-curtain-left" aria-hidden="true"></div>
    <div class="s116-curtain s116-curtain-right" aria-hidden="true"></div>
    <div class="s116-stage-in">
        <h1>Lịch thi đấu Champions League</h1>
        <?php if ($star) : ?>
            <p class="s116-stage-when"><?php echo esc_html($star['state'] === 'live' ? 'Đang đá: ' . s116_act_name($star['round']) : s116_act_name($star['round']) . ' mở màn ' . mb_strtolower(s116_weekday(s116_time('Y-m-d', $star['ts']))) . ' ' . s116_time('d/m/Y', $star['ts']) . ', ' . s116_time('H:i', $star['ts'])); ?></p>
            <div class="s116-double">
                <?php echo $side($star['home']); ?>
                <span>gặp</span>
                <?php echo $side($star['away']); ?>
            </div>
        <?php else : ?>
            <p class="s116-stage-when">Mùa giải đã hạ màn. Lịch mùa mới hiện ở đây khi có bốc thăm.</p>
        <?php endif; ?>
    </div>
</section>
<section class="s116-scene s116-playbtn">
    <h2>Chương trình mùa <?php echo esc_html(s116_fb_season_name(2, $season['season'])); ?></h2>
    <?php echo $rounds ? s116_live('acts', s116_state($season, '') . s116_acts($rounds, $now), (bool) $live) : s116_none($season, 'Nguồn chưa có lịch của mùa Cúp C1 này.'); ?>
</section>
<section class="s116-scene s116-scene-wide">
    <h2>Sơ đồ 36 ghế</h2>
    <?php echo count($table['items'][0]['rows'] ?? array()) === 36 ? s116_seats($table['items'][0]['rows']) : ($table['items'] ? s116_rank_table($table['items'][0], 2, 12) : s116_state($table, 'Chưa có bảng xếp hạng.')); ?>
    <p class="s116-scene-more"><a href="<?php echo esc_url(s116_url('standings', array(2, ''))); ?>">Mở bảng đầy đủ, có hiệu số và phong độ<?php echo s116_icon('go', 16); ?></a></p>
</section>
<?php if ($videos['items']) : ?>
    <section class="s116-scene s116-scene-wide">
        <h2>Màn chiếu</h2>
        <?php echo s116_video_grid($videos); ?>
        <p class="s116-scene-more"><a href="<?php echo esc_url(s116_url('video')); ?>">Thêm video<?php echo s116_icon('go', 16); ?></a></p>
    </section>
<?php endif; ?>
<?php if ($reads = s116_posts(8)) : ?>
    <section class="s116-scene s116-scene-wide">
        <h2>Đọc trong giờ giải lao</h2>
        <?php echo s116_post_grid($reads); ?>
        <p class="s116-scene-more"><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Vào góc đọc<?php echo s116_icon('go', 16); ?></a></p>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s116-prose s116-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

$season = s119_fb_league(78);
$rounds = s119_fb_rounds($season['items']);
$now = $rounds ? s119_fb_round_now($rounds) : '';
$here = $rounds[$now] ?? array();
$table = s119_fb_table(78);
$scorers = s119_fb_scorers(78);
$n = s119_fb_totals(s119_fb_counted($season['items']));
$live = (bool) array_filter($here, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS);
?>
<section class="s119-artwork">
    <div class="s119-artwork-say">
        <h1>Lịch thi đấu <span>Bundesliga</span></h1>
        <p>Hình tròn là đội chủ nhà, hình vuông là đội khách. Giờ in đậm là giờ Việt Nam.</p>
    </div>
    <?php if ($now !== '') : ?>
        <p class="s119-artwork-disc"><small>Vòng</small><b><?php echo (int) preg_replace('/\D+/', '', $now); ?></b></p>
        <p class="s119-artwork-box"><b><?php echo count($here); ?></b> trận trong <?php echo count(s119_event_days($here)); ?> ngày</p>
    <?php endif; ?>
    <?php if ($n['done']) : ?>
        <p class="s119-artwork-roof"><b><?php echo esc_html(s119_number($n['goals'] / $n['done'], 2)); ?></b> bàn mỗi trận mùa này</p>
    <?php endif; ?>
</section>
<?php echo $here ? s119_live('field', s119_state($season, '') . s119_field($here), $live) : '<div class="s119-casing">' . s119_state($season, 'Lịch Bundesliga mùa mới chưa có ở nguồn.') . '</div>'; ?>
<section class="s119-turns">
    <h2>Hai lượt, 34 vòng</h2>
    <p>Đen là vòng đã qua, đỏ là vòng đang xem, trắng là vòng chưa tới.</p>
    <?php echo s119_laps($rounds, $now); ?>
</section>
<div class="s119-halves">
    <section class="s119-halves-table">
        <h2>Thước đo điểm</h2>
        <?php echo $table['items'] ? s119_gauge($table['items'][0]['rows']) . s119_rank_keys($table['items'][0]) : s119_state($table, 'Mùa này chưa có điểm số.'); ?>
        <a class="s119-section-link" href="<?php echo esc_url(s119_url('standings', array(78, ''))); ?>">Xem thắng, hoà, thua<?php echo s119_icon('go', 18); ?></a>
    </section>
    <?php if ($scorers['items']) : ?>
        <section class="s119-halves-guns">
            <h2>Ba chân sút đầu</h2>
            <ol>
                <?php foreach (array_slice($scorers['items'], 0, 3) as $p) : ?>
                    <li><b><?php echo (int) $p['goals']; ?></b><span><?php echo esc_html($p['name']); ?><small><?php echo esc_html($p['club']['name']); ?></small></span></li>
                <?php endforeach; ?>
            </ol>
            <?php echo s119_fb_late($scorers); ?>
            <a class="s119-section-link" href="<?php echo esc_url(s119_url('scorers', array(78, ''))); ?>">Danh sách ghi bàn<?php echo s119_icon('go', 18); ?></a>
        </section>
    <?php endif; ?>
</div>
<?php if ($reads = s119_posts(8)) : ?>
    <section class="s119-shelf">
        <h2>Tư liệu bóng đá Đức</h2>
        <?php echo s119_post_grid($reads); ?>
        <a class="s119-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở cả kho<?php echo s119_icon('go', 18); ?></a>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s119-prose s119-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

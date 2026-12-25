<?php
defined('ABSPATH') || exit;

$next = s225_od_next(400, 8);
$live = s225_od_live();
$set = array_values(array_filter($next['items'], fn ($e) => !empty($e['od']['ou'])));
$mean = $set ? array_sum(array_map(fn ($e) => (float) $e['od']['ou'][0], $set)) / count($set) : 0;
$focus = null;
foreach ($set as $e) {
    $focus ??= count($e['near']['ou_all'] ?? array()) > 3 ? $e : null;
}
$focus ??= $set[0] ?? null;
$teams = s225_fb_teams(S225_SITE['top_leagues'][0]);
$clips = s225_videos('latest', 3);
?>
<section class="s225-lab">
    <div class="s225-lab-say">
        <h1>Kèo tài xỉu hôm nay</h1>
        <p>Vạch càng cao, trận càng được chờ nhiều bàn. Phía trên vạch là tài, phía dưới là xỉu.</p>
        <?php if ($set) : ?>
            <dl class="s225-lab-stats">
                <div><dt>Mốc trung bình</dt><dd><?php echo s225_number($mean, 2); ?></dd></div>
                <div><dt>Trận có mốc</dt><dd><?php echo count($set); ?></dd></div>
                <div><dt>Mốc từ 3 bàn</dt><dd><?php echo count(array_filter($set, fn ($e) => (float) $e['od']['ou'][0] >= 3)); ?></dd></div>
            </dl>
        <?php endif; ?>
        <?php echo s225_home_live($live); ?>
    </div>
    <?php echo $focus ? s225_tube($focus) : s225_none($next, 'Nguồn chưa mở mốc bàn thắng cho hôm nay và ngày mai.'); ?>
</section>
<?php if ($set) : ?>
    <section class="s225-gauge">
        <header class="s225-gauge-head">
            <h2>Các trận trên cùng một thước</h2>
            <?php echo s225_od_formats(); ?>
        </header>
        <?php echo s225_gauge($set); ?>
        <p class="s225-gauge-more"><a class="s225-button" href="<?php echo esc_url(s225_url('odds')); ?>">Mọi mốc tài xỉu trong ngày</a></p>
        <?php echo s225_od_note(); ?>
    </section>
<?php endif; ?>
<div class="s225-lab-more">
    <?php
    echo $teams['items'] ? s225_section('Đội nào hay có từ 3 bàn, ' . $teams['league']['name'], s225_hot_teams($teams['items']), s225_url('stats'), 'Thống kê đủ') : '';
    echo s225_section('Video mới', $clips['items'] ? s225_video_grid($clips) : '');
    echo s225_posts_zone('Đọc về bàn thắng', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s225-prose s225-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

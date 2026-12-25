<?php
defined('ABSPATH') || exit;

$bin = s126_bin(8);
$reels = s126_reels(array_slice($bin, 0, 6));
$main = $reels[0] ?? null;
foreach ($reels as $m) {
    if ($m['stats']) {
        $main = $m;
        break;
    }
}
$next = array_slice(s126_focus_events(), 0, 6);
$wave = s126_wave($reels);
$posts = s126_posts(6);
?>
<div class="s126-desk">
    <div class="s126-desk-title">
        <h1>Thống kê trận đấu, tua theo từng phút</h1>
        <p>Kéo con trượt dưới khung giữa. Tỷ số và diễn biến sẽ quay về đúng phút đó.</p>
    </div>
    <div class="s126-workspace<?php echo $main ? '' : ' s126-workspace-empty'; ?>">
        <section class="s126-pane s126-pane-bin">
            <h2 class="s126-pane-bar">Ngăn trận đã xong</h2>
            <?php if ($bin) : ?>
                <div class="s126-clips"><?php echo implode('', array_map('s126_ui_event', $bin)); ?></div>
                <a class="s126-pane-more" href="<?php echo esc_url(s126_url('results')); ?>">Mở cả ngăn</a>
            <?php else : ?>
                <?php echo s126_gap('Ngăn đang trống', 'Nguồn chưa trả trận nào đã xong của các giải lớn.'); ?>
            <?php endif; ?>
        </section>
        <?php if ($main) : ?>
            <div class="s126-pane s126-pane-reel"><?php echo s126_reel($main, 'h2'); ?></div>
            <section class="s126-pane s126-pane-stats">
                <h2 class="s126-pane-bar">Thông số</h2>
                <?php echo $main['stats'] ? s126_fb_stop($main) . s126_match_stats(array('stats' => array_slice($main['stats'], 0, 13, true)) + $main) : s126_gap('Không có thông số', 'Nguồn chỉ ghi tỷ số cho trận này.'); ?>
                <a class="s126-pane-more" href="<?php echo esc_url($main['event']['url']); ?>">Mở trận này</a>
            </section>
        <?php endif; ?>
    </div>
    <div class="s126-bench">
        <?php if ($wave !== '') : ?>
            <section class="s126-pane s126-pane-wave">
                <h2 class="s126-pane-bar">Dải âm: bàn thắng rơi vào phút nào</h2>
                <?php echo $wave; ?>
            </section>
        <?php endif; ?>
        <section class="s126-pane">
            <h2 class="s126-pane-bar">Chờ ghi hình</h2>
            <?php echo $next ? '<div class="s126-clips s126-clips-two">' . implode('', array_map('s126_ui_event', $next)) . '</div>' : s126_gap('Chưa có trận sắp tới', 'Lịch của các giải lớn đang trống trong bảy ngày.'); ?>
        </section>
    </div>
    <?php if ($posts) : ?>
        <section class="s126-pane">
            <h2 class="s126-pane-bar">Rãnh ghi chú</h2>
            <?php echo s126_post_grid($posts, 's126-writings-track'); ?>
            <a class="s126-pane-more" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở hết ghi chú</a>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s126-prose s126-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

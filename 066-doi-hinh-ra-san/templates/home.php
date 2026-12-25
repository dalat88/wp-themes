<?php
defined('ABSPATH') || exit;

$m = s139_sheet_out();
$e = $m['event'] ?? null;
$next = s139_fb_hot(6, S139_SITE['top_leagues']);
?>
<section class="s139-kickoff">
    <div class="s139-outer">
        <div class="s139-kickoff-head">
            <h1>Đội hình ra&nbsp;sân</h1>
            <?php if ($e) : ?>
                <div class="s139-kickoff-match">
                    <p><?php echo esc_html($e['league']['name'] . ', ' . s139_time('H:i d/m', $e['ts'])); ?></p>
                    <h2><span class="s139-key-home"><?php echo esc_html($e['home']['name']); ?> <small><?php echo esc_html($m['lineups']['home']['shape']); ?></small></span><?php if (s139_event_score($e, '') !== '') : ?><b><?php echo esc_html(str_replace(' ', '', s139_event_score($e, '-'))); ?></b><?php endif; ?><span class="s139-key-away"><?php echo esc_html($e['away']['name']); ?> <small><?php echo esc_html($m['lineups']['away']['shape']); ?></small></span></h2>
                </div>
            <?php else : ?>
                <p class="s139-kickoff-wait">Chưa trận nào nộp danh sách. Hai sơ đồ trống bên dưới sẽ có tên cầu thủ khoảng một giờ trước trận đầu tiên.</p>
            <?php endif; ?>
        </div>
        <?php echo s139_grass($m); ?>
        <?php if ($e) : ?>
            <?php echo s139_dugout($m); ?>
            <?php if ($e['url'] !== '') : ?><p class="s139-kickoff-more"><a href="<?php echo esc_url($e['url']); ?>">Mở trận này</a> <a href="<?php echo esc_url(s139_url('lineups')); ?>">Đội hình các trận khác</a></p><?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<section class="s139-waiting" aria-labelledby="s139-waiting-name">
    <div class="s139-outer s139-waiting-in">
        <div class="s139-waiting-say">
            <h2 id="s139-waiting-name">Đang chờ danh sách</h2>
            <p>Các đội thường nộp đội hình khoảng một giờ trước giờ bóng lăn. Giờ in to là giờ đá.</p>
            <a href="<?php echo esc_url(s139_url('fixtures')); ?>">Lịch đủ các giải</a>
        </div>
        <?php if ($next['items']) : ?>
            <div class="s139-assembly-list"><?php echo implode('', array_map('s139_ui_event', $next['items'])); ?></div>
        <?php else : ?>
            <?php echo s139_state($next, 'Các giải lớn chưa có trận nào sắp đá.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php if ($reads = s139_posts(11)) : ?>
    <section class="s139-reading" aria-labelledby="s139-reading-name">
        <div class="s139-outer">
            <header class="s139-reading-head"><h2 id="s139-reading-name">Mười một bài đá chính</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Xem cả ghế dự bị</a></header>
            <?php echo s139_post_grid($reads, 's139-formation'); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s139-prose s139-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

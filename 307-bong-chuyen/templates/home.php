<?php
defined('ABSPATH') || exit;

$today = s177_sp_day(s177_day());
$near = s177_sp_span(-1, 1);
$n = s177_event_counts($today['items']);
$live = s177_event_pick($near['items'], 'live');
$done = array_reverse(s177_event_pick($near['items'], 'ft'));
$next = array_values(array_filter(s177_event_pick($near['items'], 'ns'), fn ($e) => $e['ts'] > time()));
$front = array_merge(s177_lead_events($live, 6), $next ? s177_lead_events($next, 12) : array());
$front = array_slice($front ?: $done, 0, 12);
$tally = s177_set_tally($done);
$cats = s177_post_cats();
?>
<div class="s177-holder s177-call">
    <h1>Bóng chuyền hôm nay</h1>
    <p><?php echo esc_html(s177_weekday(s177_day()) . ' ' . s177_time('d/m')); ?> có <b><?php echo $n['all']; ?> trận</b> trong nguồn. Chủ nhà đứng phía trên lưới, khách ở phía dưới.</p>
    <?php echo s177_day_nav('sport-day', s177_day(), -1, 1); ?>
</div>
<?php ob_start(); ?>
<section class="s177-linebit" aria-label="Trận sắp đấu">
    <?php echo $front ? implode('', array_map('s177_ui_event', $front)) : s177_none($near, 'Quanh hôm nay nguồn không có trận bóng chuyền.'); ?>
</section>
<div class="s177-holder s177-call-foot"><?php echo s177_stamp($near); ?><a class="s177-button" href="<?php echo esc_url(s177_view_link('sport-day')); ?>">Đủ <?php echo $n['all']; ?> trận hôm nay</a></div>
<?php echo s177_live('net', (string) ob_get_clean()); ?>
<section class="s177-touches">
    <div class="s177-holder">
        <svg class="s177-touches-arc" viewBox="0 -14 1200 164" aria-hidden="true"><path d="M40 140Q220 -70 440 120Q620 -110 820 96Q960 -60 1160 140"/><circle cx="440" cy="112" r="13"/><circle cx="820" cy="88" r="13"/><circle cx="1160" cy="132" r="13"/></svg>
        <ol>
            <li>
                <h2><small>Nhịp một</small>Đỡ: trận rơi vào giờ nào</h2>
                <?php echo s177_hours($today['items']) ?: s177_none($today, 'Chưa có trận để chia giờ.'); ?>
                <a href="<?php echo esc_url(s177_view_link('sport-day')); ?>">Lịch theo ngày</a>
            </li>
            <li>
                <h2><small>Nhịp hai</small>Chuyền: trận xong sau mấy set</h2>
                <?php echo $tally !== '' ? $tally : s177_none($near, 'Chưa trận nào chốt đủ set.'); ?>
                <a href="<?php echo esc_url(s177_view_link('sport-stats')); ?>">Số liệu theo giải</a>
            </li>
            <?php if (s177_posts(1)) : ?>
                <li>
                    <h2><small>Nhịp ba</small>Đập: đọc để xem cho sướng</h2>
                    <ul class="s177-touches-read">
                        <?php foreach ($cats as $cat) : ?>
                            <li><a href="<?php echo esc_url($cat['url']); ?>"><?php echo esc_html($cat['name']); ?><b><?php echo (int) $cat['count']; ?></b></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endif; ?>
        </ol>
    </div>
</section>
<?php if ($done) : ?>
    <div class="s177-holder s177-under">
        <?php echo s177_section('Vừa đánh xong', '<div class="s177-linebit">' . implode('', array_map('s177_ui_event', s177_lead_events($done, 12))) . '</div>', s177_view_link('sport-done'), 'Mọi kết quả'); ?>
    </div>
<?php endif; ?>
<?php if (s177_posts(1)) : ?>
    <div class="s177-holder s177-under">
        <?php echo s177_section('Bài nên đọc', s177_post_grid(array_merge(...array_map(fn ($c) => s177_posts(1, $c['slug'], 1), array_slice($cats, 0, 5)), ...array(s177_posts(1)))), (string) get_permalink((int) get_option('page_for_posts')), 'Kho bài viết'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s177-prose s177-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

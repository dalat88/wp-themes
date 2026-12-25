<?php
defined('ABSPATH') || exit;

$day = s191_fb_day(s191_day());
$hot = s191_fb_hot(30);
$hot['items'] = array_slice(s191_event_pick($hot['items'], 'ns'), 0, 6);
$lead = (int) S191_SITE['top_leagues'][0];
$table = s191_fb_table($lead);
$total = s191_fb_totals(s191_fb_counted(s191_fb_league($lead)['items']));
$n = s191_event_counts($day['items']);
$rest = array_values(array_filter($day['items'], fn ($e) => in_array($e['state'], array('live', 'ft'), true)));
usort($rest, fn ($a, $b) => array($a['state'] === 'live' ? 0 : 1, -$a['hot'], -$a['ts']) <=> array($b['state'] === 'live' ? 0 : 1, -$b['hot'], -$b['ts']));
?>
<div class="s191-holder s191-desk">
    <section class="s191-desk-left">
        <h1>Dữ liệu bóng đá, mỗi trận một phiếu</h1>
        <p class="s191-desk-say">Hôm nay kho có <b><?php echo (int) $n['all']; ?></b> phiếu trận: <?php echo (int) $n['live']; ?> đang đá, <?php echo (int) $n['ns']; ?> chờ giờ, <?php echo (int) $n['ft']; ?> đã chốt tỷ số. Kéo một ngăn để mở giải.</p>
        <?php echo s191_cabinet($day['items']); ?>
        <div class="s191-desk-find">
            <p>Cần đọc cách tính một con số? Tìm trong ngăn bài viết.</p>
            <?php echo s191_search_form('Ví dụ: xG, hiệu số, ID đội'); ?>
        </div>
    </section>
    <section class="s191-desk-right">
        <header class="s191-desk-head">
            <h2>Khay phiếu sắp đá</h2>
            <a class="s191-section-link" href="<?php echo esc_url(s191_url('fixtures')); ?>">Cả ngày<?php echo s191_icon('go', 16); ?></a>
        </header>
        <?php echo $hot['items'] ? s191_tray($hot['items']) : s191_state($hot, 'Nguồn chưa xếp trận nào sắp tới vào khay.'); ?>
    </section>
</div>
<div class="s191-holder s191-homeside">
    <section class="s191-feed">
        <header class="s191-plate">
            <h2>Phiếu vừa ghi</h2>
            <a href="<?php echo esc_url(s191_url('live')); ?>">Xem trận đang đá</a>
        </header>
        <?php echo s191_live('log', $rest ? '<div class="s191-feed-list">' . implode('', array_map('s191_ui_event', array_slice($rest, 0, 9))) . '</div>' : s191_none($day, 'Hôm nay chưa có trận nào bắt đầu, khay này sẽ đầy dần khi bóng lăn.')); ?>
    </section>
    <section class="s191-sheet s191-cycle">
        <div>
            <h2>Sổ mùa <?php echo esc_html($table['league']['name'] . ($table['season'] ? ' ' . s191_fb_season_name($lead, $table['season']) : '')); ?></h2>
            <?php echo $total['done'] ? s191_register($total) : s191_none($table, 'Mùa này chưa có trận nào chốt.'); ?>
            <a class="s191-section-link" href="<?php echo esc_url(s191_url('stats')); ?>">Mở sổ các giải khác<?php echo s191_icon('go', 16); ?></a>
        </div>
        <div>
            <?php echo $table['items'] ? s191_rank_table($table['items'][0], $lead, 10, false) : s191_state($table, 'Giải chưa có bảng điểm.'); ?>
            <a class="s191-section-link" href="<?php echo esc_url(s191_url('standings')); ?>">Xem đủ bảng điểm<?php echo s191_icon('go', 16); ?></a>
        </div>
    </section>
    <section class="s191-paths">
        <header class="s191-plate">
            <h2>Nhãn tệp trong kho</h2>
            <a href="<?php echo esc_url(s191_url('schema')); ?>">Tra nghĩa từng trường</a>
        </header>
        <dl>
            <?php foreach (array_slice(s191_api_routes(), 0, 8, true) as $path => [, $name, $fresh]) : ?>
                <div><dt><code><?php echo esc_html($path); ?></code></dt><dd><?php echo esc_html($name); ?><small>nên đọc lại sau <?php echo esc_html($fresh); ?></small></dd></div>
            <?php endforeach; ?>
        </dl>
        <p><a class="s191-button" href="<?php echo esc_url(s191_url('api-docs')); ?>">Xem mẫu JSON từng tệp</a></p>
    </section>
    <?php if (s191_posts(1)) : ?>
        <section class="s191-read">
            <header class="s191-plate">
                <h2>Ngăn bài viết</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Toàn bộ mục lục</a>
            </header>
            <?php echo s191_shelf(s191_post_cats()); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s191-prose s191-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

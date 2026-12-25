<?php
defined('ABSPATH') || exit;

$day = s202_fb_day(s202_day());
$live = s202_fb_live();
$hot = s202_fb_hot(60);
$n = s202_event_counts($day['items']);
$top = array_flip(S202_SITE['top_leagues']);
$flying = $live['items'];
usort($flying, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot']));
$wait = s202_event_pick($hot['items'], 'ns');
$seen = array_slice($flying, 0, 10);
$seen = array_merge($seen, array_slice($wait, 0, 10 - count($seen)));
$later = array_slice($wait, max(0, 10 - count($flying)), 10);
$done = s202_event_pick($day['items'], 'ft');
$table = s202_fb_table(S202_SITE['top_leagues'][0]);
$news = s202_stories_fresh(3);
$clips = s202_clip_list('highlights?', 3);
ob_start();
?>
<section class="s202-scope">
    <div class="s202-scope-say">
        <h1>Livescore hôm nay</h1>
        <p><?php echo $flying ? '<b>' . count($flying) . '</b> trận đang trên màn radar, <b>' . $n['ns'] . '</b> trận chờ bóng lăn.' : 'Chưa có trận nào đang đá. <b>' . $n['ns'] . '</b> trận đang chờ tới giờ.'; ?></p>
        <ul class="s202-scope-keys">
            <li class="s202-scope-key-live">Đang đá, càng gần tâm càng gần hết giờ</li>
            <li>Sắp đá, đang tiến vào vành 0'</li>
        </ul>
        <?php echo s202_stamp($live); ?>
    </div>
    <?php echo s202_radar($seen); ?>
    <?php echo $seen ? s202_rack($seen) : s202_none($hot, 'Nguồn chưa có trận nào đang đá hoặc sắp đá.'); ?>
</section>
<?php
echo s202_live('radar', (string) ob_get_clean());
?>
<div class="s202-desk">
    <section class="s202-desk-done">
        <header class="s202-desk-head">
            <h2>Đã hạ cánh <small><?php echo $n['ft']; ?> trận hôm nay</small></h2>
            <a class="s202-section-link" href="<?php echo esc_url(s202_url('results')); ?>">Mọi kết quả<?php echo s202_icon('go', 16); ?></a>
        </header>
        <?php echo $done ? s202_groups($done, 9) : s202_none($day, 'Hôm nay chưa có trận nào kết thúc.'); ?>
    </section>
    <div class="s202-desk-side">
        <?php
        echo $later ? s202_section('Chờ cất cánh', implode('', array_map('s202_ui_event', $later)), s202_url('fixtures'), 'Cả lịch') : '';
        echo s202_section($table['league']['name'], $table['items'] ? s202_rank_table($table['items'][0], 0, 10, false) : s202_state($table, 'Giải chưa có bảng điểm.'), s202_url('standings'), 'Giải khác');
        echo $news['items'] ? s202_section('Ghi chép sau trận', implode('', array_map('s202_story', $news['items']))) : '';
        ?>
    </div>
</div>
<div class="s202-desk-foot">
    <?php
    echo $clips['items'] ? s202_section('Phát lại từ kênh chính chủ', s202_video_grid($clips)) : '';
    echo s202_posts_zone('Nhật ký trực ban', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s202-prose s202-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

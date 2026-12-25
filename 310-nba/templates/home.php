<?php
defined('ABSPATH') || exit;

$nba = s172_sp_span(-1, 1, array('basketball'), 'NBA');
$other = s172_sp_day(s172_day());
$live = s172_event_pick($nba['items'], 'live');
$done = array_reverse(s172_event_pick($nba['items'], 'ft'));
$next = array_values(array_filter(s172_event_pick($nba['items'], 'ns'), fn ($e) => $e['ts'] > time()));
$close = $done;
usort($close, fn ($a, $b) => abs((int) $a['home']['score'] - (int) $a['away']['score']) <=> abs((int) $b['home']['score'] - (int) $b['away']['score']));
$front = $live[0] ?? $close[0] ?? $next[0] ?? null;
$why = $live ? 'Trận NBA đang đấu' : ($close ? 'Trận sít sao nhất từ hôm qua tới nay' : 'Trận NBA gần nhất');
$rest = array_values(array_filter($other['items'], fn ($e) => $e['league']['name'] !== 'NBA'));
ob_start();
?>
<section class="s172-cube">
    <div class="s172-cinema s172-cinema-left">
        <h2>Vừa xong</h2>
        <?php echo $done ? implode('', array_map('s172_mini_game', array_slice($done, 0, 4))) : s172_none($nba, 'Từ hôm qua chưa có trận NBA nào kết thúc.'); ?>
    </div>
    <div class="s172-cinema s172-cinema-front">
        <h1>Tỷ số NBA hôm nay</h1>
        <?php echo $front ? s172_front_game($front, $why) : s172_none($nba, 'Ba ngày quanh hôm nay không có trận NBA.'); ?>
    </div>
    <div class="s172-cinema s172-cinema-right">
        <h2>Kế tiếp</h2>
        <?php echo $next ? implode('', array_map('s172_mini_game', array_slice($next, 0, 4))) : s172_none($nba, 'Nguồn chưa có trận NBA kế tiếp.'); ?>
    </div>
</section>
<p class="s172-ring"><span><b><?php echo count($live); ?></b> đang đấu</span><span><b><?php echo count($done); ?></b> đã xong</span><span><b><?php echo count($next); ?></b> sắp đấu</span><span><b><?php echo count($rest); ?></b> trận giải khác hôm nay</span></p>
<div class="s172-shellbox s172-periods">
    <?php
    echo s172_stamp($nba);
    echo s172_period(1, 'Điểm từng hiệp', implode('', array_map('s172_ui_event', array_slice(array_merge($live, $done), 0, 9))), s172_view_link('sport-done'), 'Kết quả NBA', ' s172-panels');
    echo s172_period(2, 'Giờ lên đèn', s172_tipoffs(array_slice($next, 0, 14)), s172_view_link('sport-day'), 'Lịch theo ngày');
    ?>
</div>
<?php echo s172_live('arena', (string) ob_get_clean()); ?>
<div class="s172-shellbox s172-periods">
    <?php
    $rows = '';
    foreach (array_slice(s172_event_groups($rest), 0, 12) as $g) {
        $c = s172_event_counts($g['items']);
        $rows .= '<li><b>' . esc_html($g['league']['name']) . '</b><span>' . esc_html($g['league']['country']) . '</span><meter min="0" max="' . $c['all'] . '" value="' . $c['ft'] . '">' . $c['ft'] . '</meter><em>' . $c['ft'] . '/' . $c['all'] . ' xong</em></li>';
    }
    echo s172_period(3, 'Ngoài NBA hôm nay', $rows === '' ? '' : '<ul class="s172-benches">' . $rows . '</ul>', s172_view_link('all-ball'), 'Mọi giải bóng rổ');
    echo s172_period(4, 'Đọc giữa hai hiệp', s172_post_grid(s172_posts(8)), (string) get_permalink((int) get_option('page_for_posts')), 'Toàn bộ bài');
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s172-prose s172-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

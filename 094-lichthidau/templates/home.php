<?php
defined('ABSPATH') || exit;

$today = s212_fb_day(s212_day());
$top = array_flip(S212_SITE['top_leagues']);
$open = array_values(array_filter($today['items'], fn ($e) => in_array($e['state'], array('live', 'ns'), true)));
if (count($open) < 12) {
    $next = s212_fb_day(s212_day(1));
    $open = array_merge($open, $next['items']);
}
usort($open, fn ($a, $b) => array($top[$a['league']['id']] ?? 99, -$a['hot'], $a['ts']) <=> array($top[$b['league']['id']] ?? 99, -$b['hot'], $b['ts']));
$board = array_slice($open, 0, 44);
usort($board, fn ($a, $b) => array($a['ts'], -$a['hot']) <=> array($b['ts'], -$b['hot']));
$groups = s212_event_groups($board);
$w = (int) s212_time('N');
$weekend = $w === 7 ? array(0, 6) : array(6 - $w, 7 - $w);
$n = s212_event_counts($today['items']);
?>
<div class="s212-hall">
    <header class="s212-hall-head">
        <h1>Lịch thi đấu hôm nay</h1>
        <dl>
            <div><dt>Cả ngày</dt><dd><?php echo $n['all']; ?></dd></div>
            <div><dt>Đang đá</dt><dd><?php echo $n['live']; ?></dd></div>
            <div><dt>Chưa đá</dt><dd><?php echo $n['ns']; ?></dd></div>
        </dl>
    </header>
    <div class="s212-hall-body">
        <aside class="s212-strokes">
            <h2>Tuyến</h2>
            <ul>
                <li><button type="button" data-line-pick="" aria-pressed="true"><span>Mọi giải</span><b><?php echo count($board); ?></b></button></li>
                <?php foreach (array_slice($groups, 0, 14) as $g) : ?>
                    <li><button type="button" data-line-pick="<?php echo (int) $g['league']['id']; ?>" aria-pressed="false"><?php echo s212_line_mark($g['league']); ?><span><?php echo esc_html($g['league']['name']); ?></span><b><?php echo count($g['items']); ?></b></button></li>
                <?php endforeach; ?>
            </ul>
        </aside>
        <div class="s212-depart">
            <div class="s212-depart-heads" aria-hidden="true"><span>Giờ</span><span>Tuyến</span><span>Đội</span><span>Sân</span><span>Trạng thái</span></div>
            <?php
            $rows = '';
            foreach ($board as $e) {
                $rows .= '<div data-line="' . (int) $e['league']['id'] . '">' . s212_run_row($e, s212_line_mark($e['league']) . '<span>' . esc_html($e['league']['name']) . '</span>') . '</div>';
            }
            echo s212_live('board', $rows !== '' ? $rows : s212_none($today, 'Bảng đang trống: hôm nay và ngày mai chưa có trận nào được xếp giờ.'), true, s212_day());
            ?>
            <p class="s212-depart-more"><a href="<?php echo esc_url(s212_url('fixtures')); ?>">Mở bảng đủ <?php echo $n['all']; ?> trận hôm nay<?php echo s212_icon('go', 18); ?></a></p>
        </div>
    </div>
    <section class="s212-platform">
        <h2>Bảng phút cuối tuần</h2>
        <div class="s212-platform-two">
            <?php
            foreach ($weekend as $shift) {
                $day = s212_day($shift);
                echo s212_minutes($day, s212_pool($shift, $shift, array('leagues' => S212_SITE['top_leagues']))['items']);
            }
            ?>
        </div>
    </section>
    <?php echo s212_posts_zone('Dán ở phòng chờ', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s212-prose s212-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

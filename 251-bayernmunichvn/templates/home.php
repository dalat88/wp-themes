<?php
defined('ABSPATH') || exit;

$club = s278_club();
$next = s278_club_next(6);
$done = s278_club_done(8);
$main = s278_club_leagues()[0][0];
$rank = s278_club_rank();
$row = $rank['row'];
$season = s278_fb_season_name($main, (int) $rank['table']['season']);
$sheet = s278_club_sheet();
$scorers = s278_club_scorers();
$clips = s278_club_clips(4);
$first = $next['items'][0] ?? null;
?>
<section class="s278-shellbox s278-taproom">
    <div class="s278-taproom-word">
        <h1>Bayern Munich <?php echo esc_html($season); ?>, tính tiền theo cốc</h1>
        <p>Mỗi bàn dài là một trận. Bayern ngồi đầu bên trái, mỗi bàn thắng gọi một cốc đầy. Khách ngồi bên phải, mỗi bàn thua để lại một cốc cạn.</p>
    </div>
    <?php if ($first) : $foe = s278_visitor($first); ?>
        <?php echo s278_live('next', s278_event_open($first, 's278-booked') . '<span class="s278-booked-card"><small>' . ($first['state'] === 'live' ? 'Đang phục vụ' : 'Bàn đặt trước') . '</small><b>' . esc_html($first['state'] === 'live' ? $first[$first['side']]['score'] . ' - ' . $foe['score'] : s278_time('H:i', $first['ts'])) . '</b><span>' . esc_html($first['state'] === 'live' ? $first['label'] : s278_day_label(s278_time('Y-m-d', $first['ts']))) . '</span></span><span class="s278-booked-foe">' . s278_logo($foe, 54) . '<span><small>' . ($first['side'] === 'home' ? 'Khách tới quán' : 'Bayern sang nhà') . '</small><strong>' . esc_html($foe['name']) . '</strong><small>' . esc_html($first['league']['name']) . '</small></span></span>' . s278_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
    <?php else : ?>
        <?php echo s278_none($club, 'Chưa có bàn nào đặt trước: lịch của Bayern đang trống.'); ?>
    <?php endif; ?>
</section>

<section class="s278-shellbox s278-hallway">
    <?php if ($done['items']) : ?>
        <ol>
            <?php foreach ($done['items'] as $e) : $foe = s278_visitor($e); ?>
                <li><?php echo s278_event_open($e, 's278-longtable s278-longtable-' . strtolower(s278_club_mark($e))); ?>
                    <span class="s278-longtable-day"><b><?php echo s278_time('d/m', $e['ts']); ?></b><small><?php echo esc_html($e['league']['name']); ?>, <?php echo $e['side'] === 'home' ? 'sân nhà' : 'sân khách'; ?></small></span>
                    <?php echo s278_mugs((int) $e[$e['side']]['score']); ?>
                    <strong><?php echo esc_html($e[$e['side']]['score'] . ' - ' . $foe['score']); ?></strong>
                    <?php echo s278_mugs((int) $foe['score'], false); ?>
                    <span class="s278-longtable-foe"><?php echo s278_logo($foe, 34); ?><b><?php echo esc_html($foe['name']); ?></b></span>
                <?php echo s278_event_close($e); ?></li>
            <?php endforeach; ?>
        </ol>
        <a class="s278-order" href="<?php echo esc_url(s278_url('club-done')); ?>">Mọi bàn của mùa này</a>
    <?php else : ?>
        <?php echo s278_none($club, 'Quán vừa mở cửa, chưa có trận nào đá xong.'); ?>
    <?php endif; ?>
</section>

<section class="s278-chalk">
    <div class="s278-shellbox">
        <?php if ($row) : ?>
            <div class="s278-chalk-board">
                <h2>Sổ ghi nợ ở Bundesliga</h2>
                <dl>
                    <?php foreach (array('Thắng' => 'w', 'Hoà' => 'd', 'Thua' => 'l', 'Bàn ghi' => 'gf', 'Bàn thua' => 'ga', 'Điểm' => 'pts') as $name => $key) : ?>
                        <div><dt><?php echo esc_html($name); ?></dt><dd><b><?php echo (int) $row[$key]; ?></b><?php echo s278_tally((int) $row[$key]); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <p>Sau <?php echo (int) $row['pl']; ?> trận, đếm từng năm một.</p>
            </div>
        <?php endif; ?>
        <div class="s278-tile-menu">
            <h2>Thực đơn thứ hạng</h2>
            <?php if ($rank['near']) : ?>
                <ol>
                    <?php foreach ($rank['near']['rows'] as $r) : ?>
                        <li<?php echo $row && (int) $r['rk'] === (int) $row['rk'] ? ' class="s278-tile-menu-own"' : ''; ?>><i><?php echo (int) $r['rk']; ?></i><a href="<?php echo esc_url($r['team']['url'] ?: s278_url('club-table')); ?>"><?php echo esc_html($r['team']['name']); ?></a><b><?php echo (int) $r['pts']; ?></b></li>
                    <?php endforeach; ?>
                </ol>
                <p>Con số bên phải là điểm.</p>
            <?php else : ?>
                <?php echo s278_none($rank['table'], 'Nguồn chưa in bảng xếp hạng Bundesliga.'); ?>
            <?php endif; ?>
            <a class="s278-order" href="<?php echo esc_url(s278_url('club-table')); ?>">Xem cả bảng</a>
        </div>
    </div>
</section>

<?php if (count($next['items']) > 1) : ?>
    <section class="s278-shellbox s278-coming">
        <h2>Các bàn giữ chỗ tiếp theo</h2>
        <div><?php echo implode('', array_map('s278_ui_event', array_slice($next['items'], 1, 4))); ?></div>
        <a class="s278-order" href="<?php echo esc_url(s278_url('club-next')); ?>">Lịch đến cuối mùa</a>
    </section>
<?php endif; ?>

<?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
    <section class="s278-tabletop">
        <div class="s278-shellbox">
            <h2>Mười một miếng lót cốc, sơ đồ <?php echo esc_html($set['shape'] ?: 'ra sân'); ?></h2>
            <p>Trận gặp <?php echo esc_html(s278_visitor($sheet['event'])['name']); ?>, <?php echo s278_time('d/m', $sheet['event']['ts']); ?>. Thủ môn ngồi ngoài cùng bên trái.</p>
            <?php echo s278_mats($set); ?>
            <a class="s278-order" href="<?php echo esc_url(s278_url('club-squad')); ?>">Cả đội và điểm số</a>
        </div>
    </section>
<?php endif; ?>

<?php if ($scorers['items']) : ?>
    <section class="s278-shellbox s278-pour">
        <div>
            <h2>Ai rót nhiều nhất</h2>
            <p>Một vạch trên cốc là một bàn ở Bundesliga.<?php echo $scorers['late'] ? ' Người ghi sổ của nguồn mới chép tới trận thứ ' . (int) $scorers['apps'] . '.' : ''; ?></p>
            <a class="s278-order" href="<?php echo esc_url(s278_url('scorers')); ?>">Danh sách chân sút</a>
        </div>
        <ol>
            <?php foreach (array_slice($scorers['items'], 0, 4) as $p) : ?>
                <li><?php echo s278_stein((int) $p['goals'], (int) $scorers['items'][0]['goals']); ?><b><?php echo (int) $p['goals']; ?></b><strong><?php echo esc_html($p['name']); ?></strong></li>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>

<div class="s278-shellbox s278-backroom">
    <?php echo count($clips['items']) > 1 ? s278_section('Màn hình trong quán', s278_video_grid($clips), s278_url('club-clips'), 'Các video khác') : ''; ?>
    <?php echo s278_posts_zone('Chuyện bên bàn', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s278-prose s278-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

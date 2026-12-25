<?php
defined('ABSPATH') || exit;

s275_warm_home();
$club = s275_club();
$next = s275_club_next(6);
$done = s275_club_done(12);
$main = s275_club_leagues()[0][0];
$rank = s275_club_rank();
$row = $rank['row'];
$season = s275_fb_season_name($main, (int) $rank['table']['season']);
$sheet = s275_club_sheet();
$scorers = s275_club_scorers();
$clips = s275_club_clips(4);
$first = $next['items'][0] ?? null;
?>
<section class="s275-casing s275-zoomicon">
    <?php echo s275_gable(); ?>
    <div class="s275-zoomicon-panes">
        <div class="s275-zoomicon-title">
            <h1>Chelsea mùa <?php echo esc_html($season); ?>, vườn kính mười hai chậu</h1>
            <p>Mỗi chậu là một trận vừa đá. Số cánh hoa là bàn Chelsea ghi, số lá là bàn thua. Hoa vàng là thắng, hoa trắng là hoà, hoa xám là thua. Nụ khép là trận không ghi bàn.</p>
        </div>
        <?php if ($first) : $foe = s275_guest($first); ?>
            <?php echo s275_live('next', s275_event_open($first, 's275-zoomicon-next') . '<span class="s275-zoomicon-when">' . esc_html($first['state'] === 'live' ? 'Đang đá, ' . $first['label'] : s275_day_label(s275_time('Y-m-d', $first['ts']))) . '</span><b>' . esc_html($first['state'] === 'live' ? $first[$first['side']]['score'] . ' - ' . $foe['score'] : s275_time('H:i', $first['ts'])) . '</b><span class="s275-zoomicon-foe">' . s275_logo($foe, 48) . '<span>' . ($first['side'] === 'home' ? 'Tiếp' : 'Tới sân') . ' <strong>' . esc_html($foe['name']) . '</strong><small>' . esc_html($first['league']['name']) . '</small></span></span>' . s275_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
        <?php else : ?>
            <?php echo s275_none($club, 'Các giải chưa xếp trận tiếp theo cho Chelsea.'); ?>
        <?php endif; ?>
        <?php foreach ($done['items'] as $e) : $foe = s275_guest($e); ?>
            <?php echo s275_event_open($e, 's275-pot'); ?>
                <?php echo s275_bloom((int) $e[$e['side']]['score'], (int) $foe['score'], strtolower(s275_club_mark($e))); ?>
                <span><b><?php echo esc_html($e[$e['side']]['score'] . ' - ' . $foe['score']); ?></b><strong><?php echo esc_html($foe['name']); ?></strong><small><?php echo s275_time('d/m', $e['ts']); ?>, <?php echo $e['side'] === 'home' ? 'nhà' : 'khách'; ?></small></span>
            <?php echo s275_event_close($e); ?>
        <?php endforeach; ?>
    </div>
    <?php echo $done['items'] ? '' : s275_none($club, 'Chưa có trận nào kết thúc, các chậu còn để trống.'); ?>
</section>

<?php if (count($next['items']) > 1) : ?>
    <section class="s275-casing s275-seeds">
        <header><h2>Hạt giống sắp gieo</h2><a class="s275-path" href="<?php echo esc_url(s275_url('club-next')); ?>">Lịch thi đấu cả mùa</a></header>
        <ul>
            <?php foreach (array_slice($next['items'], 1) as $e) : $foe = s275_guest($e); ?>
                <li><?php echo s275_event_open($e, 's275-seed'); ?><time><?php echo s275_time('d/m', $e['ts']); ?></time><?php echo s275_logo($foe, 44); ?><strong><?php echo esc_html($foe['name']); ?></strong><span><?php echo esc_html(s275_weekday(s275_time('Y-m-d', $e['ts'])) . ', ' . s275_time('H:i', $e['ts'])); ?></span><small><?php echo esc_html(($e['side'] === 'home' ? 'Sân nhà, ' : 'Sân khách, ') . $e['league']['name']); ?></small><?php echo s275_event_close($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<section class="s275-plot">
    <div class="s275-casing s275-plot-in">
        <?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
            <div class="s275-plot-beds">
                <h2>Luống vườn <?php echo esc_html($set['shape'] ?: 'ra sân'); ?></h2>
                <p>Mười một người ra sân trận gặp <?php echo esc_html(s275_guest($sheet['event'])['name']); ?>, <?php echo s275_time('d/m', $sheet['event']['ts']); ?>. <a href="<?php echo esc_url(s275_url('club-squad')); ?>">Xem cả ghế dự bị</a></p>
                <?php echo s275_beds($set); ?>
            </div>
        <?php endif; ?>
        <div class="s275-slate">
            <h2>Bảng phấn ở quầy</h2>
            <?php if ($rank['near']) : ?>
                <p><?php echo esc_html('Hạng ' . (int) $row['rk'] . ', ' . (int) $row['pts'] . ' điểm. Ghi ' . (int) $row['gf'] . ', thủng ' . (int) $row['ga'] . ' bàn sau ' . (int) $row['pl'] . ' trận.'); ?></p>
                <?php echo s275_rank_table($rank['near'], $main, 0, false); ?>
                <a class="s275-path" href="<?php echo esc_url(s275_url('club-table')); ?>">Cả bảng xếp hạng</a>
            <?php else : ?>
                <?php echo s275_none($rank['table'], 'Nguồn chưa có bảng xếp hạng của mùa này.'); ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($scorers['items']) : ?>
    <section class="s275-casing s275-posy">
        <div>
            <h2>Người chăm hoa</h2>
            <p>Bàn thắng ở Ngoại hạng Anh.<?php echo $scorers['late'] ? ' Nguồn đang dừng ở trận thứ ' . (int) $scorers['apps'] . ', các bàn sau đó chưa được cộng.' : ''; ?></p>
            <a class="s275-path" href="<?php echo esc_url(s275_url('scorers')); ?>">Danh sách cả giải</a>
        </div>
        <ul>
            <?php foreach (array_slice($scorers['items'], 0, 3) as $p) : ?>
                <li><?php echo s275_bloom((int) $p['goals'], 2, 'w'); ?><strong><?php echo esc_html($p['name']); ?></strong><span><?php echo (int) $p['goals']; ?> bàn, <?php echo (int) $p['assists']; ?> kiến tạo</span></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<div class="s275-casing s275-corner">
    <?php echo count($clips['items']) > 1 ? s275_section('Phim quay ở chợ', s275_video_grid($clips), s275_url('club-clips'), 'Kho video') : ''; ?>
    <?php echo s275_posts_zone('Sổ tay người làm vườn', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s275-prose s275-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

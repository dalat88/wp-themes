<?php
defined('ABSPATH') || exit;

$club = s273_club();
$next = s273_club_next(7);
$done = s273_club_done(12);
$all = s273_club_sums(s273_club_done(90)['items']);
$main = s273_club_leagues()[0][0];
$rank = s273_club_rank();
$row = $rank['row'];
$season = s273_fb_season_name($main, (int) $rank['table']['season']);
$sheet = s273_club_sheet();
$scorers = s273_club_scorers();
$clips = s273_club_clips(4);
$first = $next['items'][0] ?? null;
$days = $first ? (int) round((s273_day_ts(s273_time('Y-m-d', $first['ts'])) - s273_day_ts(s273_day())) / DAY_IN_SECONDS) : 0;
$home = array_sum($all['home']);
?>
<div class="s273-holder s273-station">
    <?php if ($first) : ?>
        <div class="s273-station-clock">
            <?php echo s273_clock((int) $first['ts']); ?>
            <p><b><?php echo s273_time('H:i', $first['ts']); ?></b> <?php echo esc_html($first['state'] === 'live' ? 'Trận đang đá, ' . $first['label'] : ($days > 1 ? 'Còn ' . $days . ' ngày' : ($days === 1 ? 'Ngày mai' : 'Hôm nay'))); ?></p>
        </div>
    <?php endif; ?>
    <div>
        <h1>Giờ bóng lăn của Arsenal, mùa <?php echo esc_html($season); ?></h1>
        <?php if ($next['items']) : ?>
            <?php ob_start(); ?>
            <ol class="s273-timetable">
                <?php foreach (array_slice($next['items'], 0, 6) as $e) : $foe = s273_visitor($e); ?>
                    <li>
                        <?php echo s273_event_open($e, 's273-depart'); ?>
                            <time><?php echo s273_time('H:i', $e['ts']); ?></time>
                            <span class="s273-depart-day"><?php echo esc_html(s273_weekday(s273_time('Y-m-d', $e['ts']), true) . ' ' . s273_time('d/m', $e['ts'])); ?></span>
                            <strong><?php echo esc_html($foe['name']); ?></strong>
                            <span class="s273-depart-gate"><?php echo $e['side'] === 'home' ? 'Sân nhà' : 'Sân khách'; ?></span>
                            <small><?php echo esc_html($e['state'] === 'live' ? $e['label'] . ', ' . $e[$e['side']]['score'] . '-' . $foe['score'] : $e['league']['name']); ?></small>
                        <?php echo s273_event_close($e); ?>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php echo s273_live('board', (string) ob_get_clean(), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
        <?php else : ?>
            <?php echo s273_none($club, 'Ban tổ chức các giải chưa xếp trận tiếp theo cho đội.'); ?>
        <?php endif; ?>
        <p class="s273-station-go"><a href="<?php echo esc_url(s273_url('club-next')); ?>">Bảng giờ cả mùa<?php echo s273_icon('go', 18); ?></a></p>
    </div>
</div>

<section class="s273-range">
    <div class="s273-holder">
        <header>
            <h2>Đường đạn các trận gần nhất</h2>
            <p>Cung phía trên mặt đất là bàn Arsenal ghi, cung phía dưới là bàn thua. Bắn càng cao, bàn càng nhiều.</p>
        </header>
        <?php echo $done['items'] ? s273_shots(array_reverse($done['items'])) : s273_none($club, 'Chưa có trận nào kết thúc ở mùa này.'); ?>
    </div>
</section>

<?php if ($sheet || $all['pl']) : ?>
    <section class="s273-holder s273-fort">
        <?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
            <div class="s273-fort-wall">
                <h2>Bức tường <?php echo esc_html($set['shape'] ?: 'ra sân'); ?></h2>
                <?php echo s273_bricks($set); ?>
                <p>Đội hình ở trận gặp <?php echo esc_html(s273_visitor($sheet['event'])['name']); ?> ngày <?php echo s273_time('d/m', $sheet['event']['ts']); ?>. <a href="<?php echo esc_url(s273_url('club-squad')); ?>">Xem dự bị và điểm số</a></p>
            </div>
        <?php endif; ?>
        <?php if ($all['pl']) : ?>
            <div class="s273-fort-facts">
                <h2>Pháo đài giữ được gì</h2>
                <p><b><?php echo $all['clean']; ?></b> trận giữ sạch lưới trong <?php echo $all['pl']; ?> trận đã có tỷ số, tính mọi giải.</p>
                <p><b><?php echo $all['home']['W']; ?></b> trận thắng sau <?php echo $home; ?> lần tiếp khách trên sân nhà, hoà <?php echo $all['home']['D']; ?>, thua <?php echo $all['home']['L']; ?>.</p>
                <p><b><?php echo s273_number($all['ga'] / $all['pl'], 1); ?></b> bàn thua mỗi trận, trong khi ghi <?php echo s273_number($all['gf'] / $all['pl'], 1); ?> bàn.</p>
                <a href="<?php echo esc_url(s273_url('club-stats')); ?>">Số liệu tách theo từng giải<?php echo s273_icon('go', 18); ?></a>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<div class="s273-holder s273-signal">
    <section>
        <h2><?php echo $row ? 'Hạng ' . (int) $row['rk'] . ' với ' . (int) $row['pts'] . ' điểm' : 'Bảng xếp hạng'; ?></h2>
        <?php echo $rank['near'] ? s273_rank_table($rank['near'], $main, 0, true) : s273_none($rank['table'], 'Nguồn chưa có bảng xếp hạng của mùa này.'); ?>
        <p class="s273-station-go"><a href="<?php echo esc_url(s273_url('club-table')); ?>">Đủ các đội<?php echo s273_icon('go', 18); ?></a></p>
    </section>
    <?php if ($scorers['items']) : ?>
        <section>
            <h2>Pháo thủ</h2>
            <ol class="s273-gunners">
                <?php foreach (array_slice($scorers['items'], 0, 4) as $p) : ?>
                    <li><b><?php echo (int) $p['goals']; ?></b><div><strong><?php echo esc_html($p['name']); ?></strong><span><?php echo (int) $p['assists']; ?> kiến tạo, <?php echo (int) $p['apps']; ?> trận</span></div></li>
                <?php endforeach; ?>
            </ol>
            <?php if ($scorers['late']) : ?>
                <p class="s273-guideline">Nguồn mới chốt số bàn của cầu thủ tới trận thứ <?php echo (int) $scorers['apps']; ?>, trong khi giải đã đá <?php echo (int) $scorers['late']; ?> vòng.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($clips['items']) : ?>
    <section class="s273-holder s273-cinema">
        <h2>Phòng chiếu cạnh sân ga</h2>
        <?php echo s273_video_grid($clips); ?>
    </section>
<?php endif; ?>

<div class="s273-holder s273-slips"><?php echo s273_posts_zone('Phiếu đọc dọc đường', 4); ?></div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s273-prose s273-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

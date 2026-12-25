<?php
defined('ABSPATH') || exit;

$club = s280_club();
$next = s280_club_next(6);
$done = s280_club_done(9);
$main = s280_club_leagues()[0][0];
$rank = s280_club_rank();
$row = $rank['row'];
$season = s280_fb_season_name($main, (int) $rank['table']['season']);
$teams = $rank['table']['items'][0]['rows'] ?? array();
$past = array_slice(array_values(array_filter($club['items'], fn ($e) => in_array($e['state'], array('ft', 'unk'), true))), -26);
$late = count(s280_event_pick($past, 'unk'));
$sheet = s280_club_sheet();
$scorers = s280_club_scorers();
$clips = s280_club_clips(4);
$first = $next['items'][0] ?? null;
?>
<div class="s280-jersey">
    <div class="s280-jersey-name">
        <h1>Inter Milan <span><?php echo esc_html($season); ?></span></h1>
    </div>
    <section class="s280-jersey-next">
        <h2>Sọc kế tiếp</h2>
        <?php if ($first) : $foe = s280_opposite($first); ?>
            <?php echo s280_live('next', s280_event_open($first, 's280-kick') . s280_logo($foe, 72) . '<span>' . esc_html($first['state'] === 'live' ? 'Đang đá, ' . $first['label'] : s280_day_label(s280_time('Y-m-d', $first['ts']))) . '</span><b>' . esc_html($first['state'] === 'live' ? $first[$first['side']]['score'] . '-' . $foe['score'] : s280_time('H:i', $first['ts'])) . '</b><strong>' . esc_html($foe['name']) . '</strong><small>' . esc_html(($first['side'] === 'home' ? 'Sân nhà, ' : 'Sân khách, ') . $first['league']['name']) . '</small>' . s280_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
            <ol>
                <?php foreach (array_slice($next['items'], 1) as $e) : $foe = s280_opposite($e); ?>
                    <li><?php echo s280_event_open($e, 's280-kick-later'); ?><time><?php echo s280_time('d/m', $e['ts']); ?></time><strong><?php echo esc_html($foe['name']); ?></strong><small><?php echo esc_html(s280_time('H:i', $e['ts']) . ($e['side'] === 'home' ? ', nhà' : ', khách')); ?></small><?php echo s280_event_close($e); ?></li>
                <?php endforeach; ?>
            </ol>
        <?php else : ?>
            <?php echo s280_none($club, 'Inter chưa được xếp trận nào tiếp theo.'); ?>
        <?php endif; ?>
        <a class="s280-pilltag" href="<?php echo esc_url(s280_url('club-next')); ?>">Trọn lịch đấu</a>
    </section>
    <section class="s280-jersey-done">
        <h2>Vừa đá xong</h2>
        <?php if ($done['items']) : ?>
            <ol>
                <?php foreach ($done['items'] as $e) : $foe = s280_opposite($e); ?>
                    <li><?php echo s280_event_open($e, 's280-stitch s280-stitch-' . strtolower(s280_club_mark($e))); ?><b><?php echo esc_html($e[$e['side']]['score'] . '-' . $foe['score']); ?></b><span><strong><?php echo esc_html($foe['name']); ?></strong><small><?php echo esc_html(s280_time('d/m', $e['ts']) . ', ' . $e['league']['name']); ?></small></span><?php echo s280_event_close($e); ?></li>
                <?php endforeach; ?>
            </ol>
        <?php else : ?>
            <?php echo s280_none($club, 'Chưa có tỷ số nào của Inter trong mùa này.'); ?>
        <?php endif; ?>
        <a class="s280-pilltag" href="<?php echo esc_url(s280_url('club-done')); ?>">Mọi tỷ số</a>
    </section>
    <section class="s280-jersey-rank">
        <h2>Serie A</h2>
        <?php if ($teams) : ?>
            <ol>
                <?php foreach ($teams as $r) : ?>
                    <li<?php echo (int) $r['team']['id'] === (int) S280_SITE['club']['id'] ? ' class="s280-jersey-own"' : ''; ?>><i><?php echo (int) $r['rk']; ?></i><span><?php echo esc_html($r['team']['name']); ?></span><b><?php echo (int) $r['pts']; ?></b></li>
                <?php endforeach; ?>
            </ol>
        <?php else : ?>
            <?php echo s280_none($rank['table'], 'Nguồn chưa dệt xong bảng Serie A.'); ?>
        <?php endif; ?>
        <a class="s280-pilltag" href="<?php echo esc_url(s280_url('club-table')); ?>">Bảng chi tiết</a>
    </section>
    <section class="s280-jersey-goals">
        <h2>Ai ghi bàn</h2>
        <?php if ($scorers['items']) : ?>
            <ol>
                <?php foreach (array_slice($scorers['items'], 0, 4) as $p) : ?>
                    <li><b><?php echo (int) $p['goals']; ?></b><strong><?php echo esc_html($p['name']); ?></strong></li>
                <?php endforeach; ?>
            </ol>
            <p>Tính riêng Serie A.<?php echo $scorers['late'] ? ' Nguồn mới đếm đến trận thứ ' . (int) $scorers['apps'] . '.' : ''; ?></p>
        <?php else : ?>
            <p>Nguồn chưa có danh sách ghi bàn.</p>
        <?php endif; ?>
        <a class="s280-pilltag" href="<?php echo esc_url(s280_url('scorers')); ?>">Cả Serie A</a>
    </section>
</div>

<?php if ($past) : ?>
    <section class="s280-scan">
        <header>
            <h2>Mã vạch mùa giải</h2>
            <p>Một vạch là một trận, càng nhiều bàn thắng vạch càng rộng. Lam là thắng, vàng là hoà, xám là thua. Số to là bàn của Inter.<?php echo $late ? esc_html(' Dấu hỏi là ' . $late . ' trận còn chờ nguồn báo tỷ số.') : ''; ?></p>
        </header>
        <?php echo s280_barcode($past); ?>
    </section>
<?php endif; ?>

<?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
    <section class="s280-loom">
        <header>
            <h2>Mười một sợi dọc</h2>
            <p>Sơ đồ <?php echo esc_html($set['shape'] ?: 'ra sân'); ?> ở trận gặp <?php echo esc_html(s280_opposite($sheet['event'])['name']); ?>, <?php echo s280_time('d/m', $sheet['event']['ts']); ?>. Mỗi người một sọc, đứng càng cao là đá càng gần khung thành đối phương. <a href="<?php echo esc_url(s280_url('club-squad')); ?>">Đội hình và điểm số</a></p>
        </header>
        <?php echo s280_threads($set); ?>
    </section>
<?php endif; ?>

<div class="s280-envelope s280-remnant">
    <?php echo count($clips['items']) > 1 ? s280_section('Inter lên hình', s280_video_grid($clips), s280_url('club-clips'), 'Kho clip') : ''; ?>
    <?php echo s280_posts_zone('Ghi bên khung cửi', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s280-prose s280-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

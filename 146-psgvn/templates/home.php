<?php
defined('ABSPATH') || exit;

$club = s279_club();
$next = s279_club_next(6);
$done = s279_club_done(60);
$main = s279_club_leagues()[0][0];
$rank = s279_club_rank();
$row = $rank['row'];
$season = s279_fb_season_name($main, (int) $rank['table']['season']);
$total = count($done['items']);
$looks = array_slice($done['items'], 0, 8);
$sheet = s279_club_sheet();
$scorers = s279_club_scorers();
$clips = s279_club_clips(4);
$first = $next['items'][0] ?? null;
$words = array('W' => 'Thắng', 'D' => 'Hoà', 'L' => 'Thua');
?>
<section class="s279-opening">
    <?php echo s279_beam_light(); ?>
    <div class="s279-opening-in">
        <div class="s279-opening-title">
            <h1>PSG <span>Paris Saint-Germain, mùa <?php echo esc_html($season); ?></span></h1>
        </div>
        <svg class="s279-opening-walk" viewBox="0 0 300 600" preserveAspectRatio="none" aria-hidden="true"><path d="M105 0h90l105 600H0z"/></svg>
        <?php if ($first) : $foe = s279_facing($first); ?>
            <?php echo s279_live('next', s279_event_open($first, 's279-opening-next') . s279_logo($foe, 72) . '<b>' . esc_html($first['state'] === 'live' ? $first[$first['side']]['score'] . ':' . $foe['score'] : s279_time('H:i', $first['ts'])) . '</b><strong>' . esc_html($foe['name']) . '</strong><span>' . esc_html($first['state'] === 'live' ? 'Đang đá, ' . $first['label'] : s279_day_label(s279_time('Y-m-d', $first['ts']))) . '</span><small>' . esc_html(($first['side'] === 'home' ? 'Sân nhà, ' : 'Sân khách, ') . $first['league']['name']) . '</small>' . s279_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
        <?php else : ?>
            <?php echo s279_none($club, 'PSG chưa có buổi diễn kế tiếp trong lịch.'); ?>
        <?php endif; ?>
        <p class="s279-opening-note">Dưới đây, mỗi trận đã đá là một look bước ra từ đường băng. Trận sân nhà rẽ trái, trận sân khách rẽ phải. Tỷ số của PSG đọc trước.</p>
    </div>
</section>

<?php if ($looks) : ?>
    <section class="s279-catwalk">
        <h2 class="s279-sr">Các trận PSG vừa đá</h2>
        <ol>
            <?php foreach ($looks as $i => $e) : $foe = s279_facing($e); ?>
                <li><?php echo s279_event_open($e, 's279-look s279-look-' . $e['side']); ?>
                    <span class="s279-look-step"><?php echo s279_logo($foe, 60); ?><time><?php echo s279_time('d/m', $e['ts']); ?></time></span>
                    <span class="s279-look-text"><small>Look <?php echo $total - $i; ?></small><b><?php echo esc_html($e[$e['side']]['score'] . ':' . $foe['score']); ?></b><strong><?php echo esc_html($foe['name']); ?></strong><span><?php echo esc_html($words[s279_club_mark($e)] . ', ' . $e['league']['name']); ?></span></span>
                <?php echo s279_event_close($e); ?></li>
            <?php endforeach; ?>
        </ol>
        <a class="s279-exit" href="<?php echo esc_url(s279_url('club-done')); ?>">Đủ <?php echo (int) $total; ?> look của mùa</a>
    </section>
<?php endif; ?>

<?php if (count($next['items']) > 1) : ?>
    <section class="s279-frontrow">
        <div class="s279-container">
            <h2>Hàng ghế sát sàn đã ghi tên</h2>
            <ol>
                <?php foreach (array_slice($next['items'], 1) as $e) : $foe = s279_facing($e); ?>
                    <li><?php echo s279_event_open($e, 's279-invite'); ?><small>Tháng <?php echo s279_time('n', $e['ts']); ?></small><b><?php echo s279_time('d', $e['ts']); ?></b><strong><?php echo esc_html($foe['name']); ?></strong><span><?php echo esc_html(s279_weekday(s279_time('Y-m-d', $e['ts'])) . ', ' . s279_time('H:i', $e['ts'])); ?></span><span><?php echo esc_html(($e['side'] === 'home' ? 'Sân nhà, ' : 'Sân khách, ') . $e['league']['name']); ?></span><?php echo s279_event_close($e); ?></li>
                <?php endforeach; ?>
            </ol>
        </div>
    </section>
<?php endif; ?>

<section class="s279-container s279-billing">
    <?php if ($row) : ?>
        <p class="s279-billing-no"><small>Hạng ở Ligue 1</small><b><?php echo (int) $row['rk']; ?></b><span><?php echo esc_html((int) $row['pts'] . ' điểm, ' . (int) $row['gf'] . ' bàn ghi, ' . (int) $row['ga'] . ' bàn thua'); ?></span></p>
    <?php endif; ?>
    <div>
        <h2>Thứ tự trên sàn</h2>
        <?php echo $rank['near'] ? s279_rank_table($rank['near'], $main, 0, false) : s279_none($rank['table'], 'Nguồn chưa công bố thứ tự các đội Ligue 1.'); ?>
        <a class="s279-exit" href="<?php echo esc_url(s279_url('club-table')); ?>">Bảng xếp hạng đầy đủ</a>
    </div>
</section>

<?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
    <section class="s279-dressing">
        <div class="s279-container">
            <header><h2>Giá treo đồ <?php echo esc_html($set['shape'] ?: 'trước giờ bóng lăn'); ?></h2><p>Mười một chiếc áo PSG mặc trong trận gặp <?php echo esc_html(s279_facing($sheet['event'])['name']); ?>, <?php echo s279_time('d/m', $sheet['event']['ts']); ?>. <a href="<?php echo esc_url(s279_url('club-squad')); ?>">Xem cả phòng thay đồ</a></p></header>
            <?php echo s279_rack($set); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($scorers['items']) : ?>
    <section class="s279-container s279-names">
        <h2>Những cái tên được gọi nhiều</h2>
        <ol>
            <?php foreach (array_slice($scorers['items'], 0, 4) as $p) : ?>
                <li><strong><?php echo esc_html($p['name']); ?></strong><b><?php echo (int) $p['goals']; ?></b></li>
            <?php endforeach; ?>
        </ol>
        <p>Số bàn ở Ligue 1.<?php echo $scorers['late'] ? ' Nguồn cập nhật phần này chậm, hiện mới tới trận thứ ' . (int) $scorers['apps'] . '.' : ''; ?> <a href="<?php echo esc_url(s279_url('scorers')); ?>">Bảng ghi bàn cả giải</a></p>
    </section>
<?php endif; ?>

<div class="s279-container s279-press">
    <?php echo count($clips['items']) > 1 ? s279_section('Máy quay cuối sàn', s279_video_grid($clips), s279_url('club-clips'), 'Tất cả clip') : ''; ?>
    <?php echo s279_posts_zone('Ghi chú sau buổi diễn', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s279-prose s279-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

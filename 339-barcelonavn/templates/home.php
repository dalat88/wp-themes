<?php
defined('ABSPATH') || exit;

$club = s277_club();
$next = s277_club_next(40);
$main = s277_club_leagues()[0][0];
$rank = s277_club_rank();
$row = $rank['row'];
$season = s277_fb_season_name($main, (int) $rank['table']['season']);
$past = array_slice(array_values(array_filter($club['items'], fn ($e) => in_array($e['state'], array('ft', 'unk'), true))), -32);
$late = count(s277_event_pick($past, 'unk'));
$first = $next['items'][0] ?? null;
$gap = (7 - (count($past) + 3) % 7) % 7;
$soon = array_slice($next['items'], 1, $gap < 4 ? $gap + 7 : $gap);
$cells = array_merge($past, $soon);
$kinds = array_map(fn ($e) => $e['state'] === 'ft' ? strtolower(s277_club_mark($e)) : ($e['state'] === 'unk' ? 'q' : 'next'), $cells);
[$wide, $wide_rows] = s277_boxes($kinds, 7, array(array(array(0, 0, 3, 2), 'title'), array(array(3, 0, 2, 2), 'sun')));
[$slim, $slim_rows] = s277_boxes($kinds, 3, array(array(array(0, 0, 3, 2), 'title'), array(array(0, 2, 3, 2), 'sun')));
$sheet = s277_club_sheet();
$scorers = s277_club_scorers();
$clips = s277_club_clips(4);
?>
<section class="s277-mosaic">
    <?php echo s277_tessera($wide, 7, $wide_rows, 's277-tessera-wide'); ?>
    <?php echo s277_tessera($slim, 3, $slim_rows, 's277-tessera-slim'); ?>
    <div class="s277-mosaic-grid">
        <div class="s277-mosaic-title">
            <h1>Barcelona <span>ghép mùa <?php echo esc_html($season); ?></span></h1>
            <?php if ($row) : ?>
                <p><?php echo esc_html('Hạng ' . (int) $row['rk'] . ' LaLiga, ' . (int) $row['pts'] . ' điểm sau ' . (int) $row['pl'] . ' trận'); ?></p>
            <?php endif; ?>
        </div>
        <?php if ($first) : $foe = s277_against($first); ?>
            <?php echo s277_live('next', s277_event_open($first, 's277-mosaic-next') . '<span>' . esc_html($first['state'] === 'live' ? 'Đang đá, ' . $first['label'] : s277_day_label(s277_time('Y-m-d', $first['ts']))) . '</span><b>' . esc_html($first['state'] === 'live' ? $first[$first['side']]['score'] . ' - ' . $foe['score'] : s277_time('H:i', $first['ts'])) . '</b><strong>' . s277_logo($foe, 34) . esc_html($foe['name']) . '</strong><span>' . esc_html(($first['side'] === 'home' ? 'Sân nhà, ' : 'Sân khách, ') . $first['league']['name']) . '</span>' . s277_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
        <?php else : ?>
            <div class="s277-mosaic-next"><?php echo s277_state($club, 'Barca chưa có lịch cho trận kế tiếp.'); ?></div>
        <?php endif; ?>
        <?php foreach ($cells as $i => $e) : $foe = s277_against($e); ?>
            <?php echo s277_event_open($e, 's277-piece s277-piece-' . $kinds[$i]); ?><b><?php echo $e['state'] === 'ft' ? esc_html($e[$e['side']]['score'] . ' - ' . $foe['score']) : ($e['state'] === 'unk' ? 'Chờ' : esc_html(s277_time('d/m', $e['ts']))); ?></b><strong><?php echo esc_html($foe['name']); ?></strong><small><?php echo esc_html(($e['state'] === 'ft' || $e['state'] === 'unk' ? s277_time('d/m', $e['ts']) : s277_time('H:i', $e['ts'])) . ($e['side'] === 'home' ? ', nhà' : ', khách')); ?></small><?php echo s277_event_close($e); ?>
        <?php endforeach; ?>
    </div>
</section>
<div class="s277-holder s277-mosaic-key">
    <ul>
        <li>Thắng</li>
        <li class="s277-key-d">Hoà</li>
        <li class="s277-key-l">Thua</li>
        <li class="s277-key-next">Mảnh chưa tráng men: trận sắp tới</li>
    </ul>
    <p>Mỗi mảnh gốm là một trận, ghép từ đầu mùa. Tỷ số ghi bàn của Barca trước.<?php echo $late ? esc_html(' Còn ' . $late . ' mảnh chữ Chờ vì nguồn chưa chốt tỷ số.') : ''; ?></p>
</div>

<section class="s277-holder s277-studio">
    <div class="s277-studio-table">
        <h2>Barca đứng giữa ai</h2>
        <?php echo $rank['near'] ? s277_rank_table($rank['near'], $main, 0, false) : s277_none($rank['table'], 'Nguồn chưa có thứ hạng LaLiga của mùa này.'); ?>
        <a class="s277-tab" href="<?php echo esc_url(s277_url('club-table')); ?>">Bảng đủ các đội</a>
    </div>
    <?php if ($scorers['items']) : ?>
        <div>
            <h2>Mỗi bàn một viên gạch</h2>
            <ol class="s277-bricks">
                <?php foreach (array_slice($scorers['items'], 0, 5) as $p) : ?>
                    <li><strong><?php echo esc_html($p['name']); ?></strong><b><?php echo (int) $p['goals']; ?></b><span aria-hidden="true"><?php echo str_repeat('<i></i>', min(40, (int) $p['goals'])); ?></span></li>
                <?php endforeach; ?>
            </ol>
            <p>Bàn thắng ở LaLiga.<?php echo $scorers['late'] ? ' Nguồn mới cộng tới trận thứ ' . (int) $scorers['apps'] . ' của đội.' : ''; ?></p>
            <a class="s277-tab" href="<?php echo esc_url(s277_url('scorers')); ?>">Chân sút cả giải</a>
        </div>
    <?php endif; ?>
</section>

<?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
    <section class="s277-lagoon">
        <div class="s277-holder">
            <div>
                <h2>Đội hình <?php echo esc_html($set['shape'] ?: 'ra sân'); ?></h2>
                <p>Mười một mảnh ghép trong trận gặp <?php echo esc_html(s277_against($sheet['event'])['name']); ?> ngày <?php echo s277_time('d/m', $sheet['event']['ts']); ?>.</p>
                <?php echo $set['coach'] !== '' ? '<p>Huấn luyện viên ' . esc_html($set['coach']) . '</p>' : ''; ?>
                <a class="s277-tab" href="<?php echo esc_url(s277_url('club-squad')); ?>">Điểm từng người</a>
            </div>
            <?php echo s277_medals($set); ?>
        </div>
    </section>
<?php endif; ?>

<div class="s277-holder s277-yard">
    <?php echo count($clips['items']) > 1 ? s277_section('Barca trên video', s277_video_grid($clips), s277_url('club-clips'), 'Thêm video') : ''; ?>
    <?php echo s277_posts_zone('Ghi chép ở xưởng gốm', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s277-prose s277-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

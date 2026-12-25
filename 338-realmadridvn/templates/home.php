<?php
defined('ABSPATH') || exit;

$club = s276_club();
$next = s276_club_next(5);
$main = s276_club_leagues()[0][0];
$rank = s276_club_rank();
$row = $rank['row'];
$season = s276_fb_season_name($main, (int) $rank['table']['season']);
$past = array_values(array_filter($club['items'], fn ($e) => in_array($e['state'], array('ft', 'unk'), true)));
$late = count(s276_event_pick($past, 'unk'));
$sheet = s276_club_sheet();
$scorers = s276_club_scorers();
$clips = s276_club_clips(4);
$first = $next['items'][0] ?? null;
?>
<section class="s276-casing s276-temple">
    <div class="s276-temple-brow">
        <?php echo s276_pediment(); ?>
        <?php if ($row) : ?>
            <p class="s276-temple-rank"><small>Hạng</small><b><?php echo (int) $row['rk']; ?></b></p>
        <?php endif; ?>
    </div>
    <div class="s276-temple-frieze">
        <h1>Real Madrid <span><?php echo esc_html($season); ?></span></h1>
        <?php if ($row) : ?>
            <dl class="s276-gilt">
                <div><dd><?php echo (int) $row['w']; ?></dd><dt>trận thắng</dt></div>
                <div><dd><?php echo (int) $row['gf']; ?></dd><dt>bàn ghi</dt></div>
                <div><dd><?php echo (int) $row['ga']; ?></dd><dt>bàn thua</dt></div>
                <div><dd><?php echo (int) $row['pts']; ?></dd><dt>điểm</dt></div>
            </dl>
            <p>Bốn con số dát vàng lấy từ bảng LaLiga, sau <?php echo (int) $row['pl']; ?> trận.</p>
        <?php endif; ?>
    </div>
    <?php if ($past) : ?>
        <?php echo s276_temple($past); ?>
        <div class="s276-stylobate" aria-hidden="true"></div>
        <p class="s276-temple-key">Mỗi cột là một tháng, mỗi khối đá là một trận ở mọi giải, trận mới nằm trên. Đá vàng là thắng, đá trắng là hoà, đá tím là thua.<?php echo $late ? esc_html(' Khối viền đứt là ' . $late . ' trận nguồn chưa chốt tỷ số.') : ''; ?></p>
    <?php else : ?>
        <?php echo s276_none($club, 'Mùa này chưa có trận nào xong, các cột sẽ mọc lên sau trận đầu tiên.'); ?>
    <?php endif; ?>
</section>

<?php if ($first) : $foe = s276_rival($first); ?>
    <section class="s276-carve">
        <div class="s276-casing">
            <h2>Sắp khắc lên đá</h2>
            <?php echo s276_live('next', s276_event_open($first, 's276-carve-first') . '<span>' . esc_html($first['state'] === 'live' ? 'Đang đá, ' . $first['label'] : s276_day_label(s276_time('Y-m-d', $first['ts'])) . ', ' . s276_time('H:i', $first['ts'])) . '</span><strong>' . esc_html($foe['name']) . '</strong>' . ($first['state'] === 'live' ? '<em>' . esc_html($first[$first['side']]['score'] . ' - ' . $foe['score']) . '</em>' : '') . '<span>' . s276_logo($foe, 40) . esc_html(($first['side'] === 'home' ? 'Sân nhà, ' : 'Sân khách, ') . $first['league']['name']) . '</span>' . s276_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
            <ol>
                <?php foreach (array_slice($next['items'], 1) as $e) : $foe = s276_rival($e); ?>
                    <li><?php echo s276_event_open($e, 's276-carve-line'); ?><time><?php echo s276_time('d/m', $e['ts']); ?></time><strong><?php echo esc_html($foe['name']); ?></strong><span><?php echo esc_html(s276_time('H:i', $e['ts']) . ', ' . ($e['side'] === 'home' ? 'nhà' : 'khách')); ?></span><?php echo s276_event_close($e); ?></li>
                <?php endforeach; ?>
            </ol>
            <a class="s276-vow" href="<?php echo esc_url(s276_url('club-next')); ?>">Toàn bộ lịch thi đấu</a>
        </div>
    </section>
<?php else : ?>
    <div class="s276-casing"><?php echo s276_state($club, 'Chưa có lịch cho trận kế tiếp của Real Madrid.'); ?></div>
<?php endif; ?>

<?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
    <section class="s276-casing s276-gallery">
        <h2>Mười một pho tượng</h2>
        <p>Sơ đồ <?php echo esc_html($set['shape'] ?: 'ra sân'); ?> trong trận gặp <?php echo esc_html(s276_rival($sheet['event'])['name']); ?>, <?php echo s276_time('d/m', $sheet['event']['ts']); ?></p>
        <?php echo s276_statues($set); ?>
        <a class="s276-vow" href="<?php echo esc_url(s276_url('club-squad')); ?>">Dự bị và điểm cầu thủ</a>
    </section>
<?php endif; ?>

<section class="s276-tablet">
    <div class="s276-casing">
        <div>
            <h2>Bia đá LaLiga</h2>
            <?php echo $rank['near'] ? s276_rank_table($rank['near'], $main, 0, false) : s276_none($rank['table'], 'Nguồn chưa gửi bảng xếp hạng LaLiga.'); ?>
            <a class="s276-vow" href="<?php echo esc_url(s276_url('club-table')); ?>">Đọc cả bảng</a>
        </div>
        <?php if ($scorers['items']) : ?>
            <div class="s276-tablet-men">
                <h2>Tên khắc bằng vàng</h2>
                <ol>
                    <?php foreach (array_slice($scorers['items'], 0, 4) as $p) : ?>
                        <li><b><?php echo (int) $p['goals']; ?></b><strong><?php echo esc_html($p['name']); ?></strong></li>
                    <?php endforeach; ?>
                </ol>
                <p>Số bàn ở LaLiga.<?php echo $scorers['late'] ? ' Danh sách của nguồn dừng ở trận thứ ' . (int) $scorers['apps'] . '.' : ''; ?> <a href="<?php echo esc_url(s276_url('scorers')); ?>">Xem cả giải</a></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<div class="s276-casing s276-annex">
    <?php echo count($clips['items']) > 1 ? s276_section('Phim tư liệu', s276_video_grid($clips), s276_url('club-clips'), 'Mọi video') : ''; ?>
    <?php echo s276_posts_zone('Cuộn giấy trong đền', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s276-prose s276-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

$club = s274_club();
$next = s274_club_next(6);
$main = s274_club_leagues()[0][0];
$rank = s274_club_rank();
$row = $rank['row'];
$season = s274_fb_season_name($main, (int) $rank['table']['season']);
$past = array_slice(array_reverse(array_values(array_filter($club['items'], fn ($e) => in_array($e['state'], array('ft', 'unk'), true)))), 0, 11);
$sheet = s274_club_sheet();
$scorers = s274_club_scorers();
$clips = s274_club_clips(3);
$first = $next['items'][0] ?? null;
?>
<div class="s274-map">
    <section class="s274-basin">
        <?php echo s274_ripple('s274-ripple'); ?>
        <div class="s274-basin-main">
            <h1>Manchester City trên dòng kênh mùa <?php echo esc_html($season); ?></h1>
            <?php if ($first) : $foe = s274_bank($first); ?>
                <?php echo s274_live('next', s274_event_open($first, 's274-mooring') . s274_logo($foe, 64) . '<span><small>' . ($first['state'] === 'live' ? 'Đang qua cầu, ' . esc_html($first['label']) : 'Cây cầu tới') . '</small><strong>' . esc_html($foe['name']) . ($first['state'] === 'live' ? ' ' . esc_html($first[$first['side']]['score'] . '-' . $foe['score']) : '') . '</strong><span>' . esc_html(s274_time('H:i', $first['ts']) . ', ' . mb_strtolower(s274_day_label(s274_time('Y-m-d', $first['ts']))) . ', ' . ($first['side'] === 'home' ? 'sân nhà' : 'sân khách')) . '</span></span>' . s274_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
            <?php endif; ?>
        </div>
        <?php if (count($next['items']) > 1) : ?>
            <div class="s274-basin-side">
                <h2>Các bến phía trước</h2>
                <ol>
                    <?php foreach (array_slice($next['items'], 1) as $e) : ?>
                        <li><?php echo s274_event_open($e, 's274-quay'); ?><time><?php echo s274_time('d/m', $e['ts']); ?></time><strong><?php echo esc_html(s274_bank($e)['name']); ?></strong><span><?php echo s274_time('H:i', $e['ts']); ?></span><?php echo s274_event_close($e); ?></li>
                    <?php endforeach; ?>
                </ol>
                <a class="s274-ferry" href="<?php echo esc_url(s274_url('club-next')); ?>">Toàn bộ lịch đấu<?php echo s274_icon('go', 18); ?></a>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($past) : ?>
        <?php echo s274_canal($past); ?>
        <div class="s274-key">
            <p>Đi xuôi trang là ngược dòng thời gian. Mỗi cây cầu là một đối thủ, tỷ số ghi bàn của City trước.</p>
            <ul>
                <li><i class="s274-bridge-w"></i>Thắng</li>
                <li><i class="s274-bridge-d"></i>Hoà</li>
                <li><i class="s274-bridge-l"></i>Thua</li>
                <li><i class="s274-bridge-wait"></i>Nguồn chưa chốt tỷ số</li>
            </ul>
            <a class="s274-ferry" href="<?php echo esc_url(s274_url('club-done')); ?>">Ngược tới trận đầu mùa<?php echo s274_icon('go', 18); ?></a>
        </div>
    <?php else : ?>
        <?php echo s274_none($club, 'Chưa có cây cầu nào được bắc: mùa giải chưa có trận kết thúc.'); ?>
    <?php endif; ?>

    <section class="s274-level">
        <h2>Mực nước ở Ngoại hạng Anh</h2>
        <?php if ($row) : $top = max(1, ...array_map(fn ($r) => (int) $r['pts'], $rank['near']['rows'])); ?>
            <p>City đứng thứ <?php echo (int) $row['rk']; ?> sau <?php echo (int) $row['pl']; ?> trận: thắng <?php echo (int) $row['w']; ?>, hoà <?php echo (int) $row['d']; ?>, thua <?php echo (int) $row['l']; ?>. Cột nước là số điểm.</p>
            <ol>
                <?php foreach ($rank['near']['rows'] as $r) : ?>
                    <li<?php echo (int) $r['team']['id'] === (int) $row['team']['id'] ? ' class="s274-level-us"' : ''; ?>><b><?php echo (int) $r['pts']; ?></b><svg width="10" height="<?php echo (int) round(190 * max(0, (int) $r['pts']) / $top); ?>" aria-hidden="true"></svg><span><?php echo (int) $r['rk']; ?>. <?php echo esc_html($r['team']['name']); ?></span></li>
                <?php endforeach; ?>
            </ol>
            <a class="s274-ferry" href="<?php echo esc_url(s274_url('club-table')); ?>">Bảng xếp hạng đầy đủ<?php echo s274_icon('go', 18); ?></a>
        <?php else : ?>
            <?php echo s274_none($rank['table'], 'Nguồn chưa có bảng xếp hạng của mùa này.'); ?>
        <?php endif; ?>
    </section>

    <?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
        <section class="s274-port">
            <header>
                <h2>Đội thuyền <?php echo esc_html($set['shape'] ?: 'ra sân'); ?></h2>
                <p>Thủ môn ở thượng nguồn, tiền đạo ở cửa biển. Danh sách của trận gặp <?php echo esc_html(s274_bank($sheet['event'])['name']); ?>, <?php echo s274_time('d/m', $sheet['event']['ts']); ?>.</p>
            </header>
            <?php echo s274_harbour($set); ?>
            <a class="s274-ferry" href="<?php echo esc_url(s274_url('club-squad')); ?>">Dự bị và điểm từng người<?php echo s274_icon('go', 18); ?></a>
        </section>
    <?php endif; ?>

    <?php if ($scorers['items']) : ?>
        <section class="s274-catch">
            <h2>Ai ghi bàn cho City</h2>
            <ul>
                <?php foreach (array_slice($scorers['items'], 0, 5) as $p) : ?>
                    <li><?php echo $p['photo'] !== '' ? '<img class="s274-face" src="' . esc_url($p['photo']) . '" alt="" width="64" height="64" loading="lazy" decoding="async">' : ''; ?><strong><?php echo esc_html($p['name']); ?></strong><span><?php echo (int) $p['goals']; ?> bàn, <?php echo (int) $p['assists']; ?> kiến tạo</span></li>
                <?php endforeach; ?>
            </ul>
            <?php if ($scorers['late']) : ?>
                <p class="s274-helpline">Số bàn tính tới trận thứ <?php echo (int) $scorers['apps']; ?> vì nguồn chưa cộng các trận sau đó.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php echo count($clips['items']) > 1 ? s274_section('Phim chiếu ven kênh', s274_video_grid($clips), s274_url('club-clips'), 'Thêm video', 's274-banks') : ''; ?>
    <?php echo s274_posts_zone('Nhật ký trên thuyền', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s274-prose s274-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

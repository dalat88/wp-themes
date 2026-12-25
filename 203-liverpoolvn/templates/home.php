<?php
defined('ABSPATH') || exit;

$club = s272_club();
$next = s272_club_next(7);
$main = s272_club_leagues()[0][0];
$rank = s272_club_rank();
$row = $rank['row'];
$season = s272_fb_season_name($main, (int) $rank['table']['season']);
$past = array_values(array_filter($club['items'], fn ($e) => in_array($e['state'], array('ft', 'unk'), true)));
$wait = count(s272_event_pick($past, 'unk'));
$sheet = s272_club_sheet();
$scorers = s272_club_scorers();
$clips = s272_club_clips(3);
$first = $next['items'][0] ?? null;
?>
<div class="s272-song">
    <header class="s272-song-top">
        <h1>Liverpool, bản hợp ca mùa <?php echo esc_html($season); ?></h1>
        <?php if ($first) : $foe = s272_rival($first); ?>
            <?php echo s272_live('next', s272_event_open($first, 's272-cue') . '<span>' . ($first['state'] === 'live' ? 'Đang đá, ' . esc_html($first['label']) . ':' : 'Câu tiếp theo:') . '</span> ' . s272_logo($foe, 40) . ' <strong>' . esc_html($foe['name']) . ($first['state'] === 'live' ? ' ' . esc_html($first[$first['side']]['score'] . '-' . $foe['score']) : '') . '</strong> <span>' . esc_html(($first['side'] === 'home' ? 'tới Anfield' : 'đón trên sân khách') . ', ' . s272_time('H:i', $first['ts']) . ' ' . mb_strtolower(s272_day_label(s272_time('Y-m-d', $first['ts'])))) . '</span>' . s272_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
        <?php endif; ?>
    </header>

    <?php if ($past) : ?>
        <?php echo s272_staff($past); ?>
        <ul class="s272-legend">
            <li><?php echo s272_note_head('w'); ?>Thắng, nốt càng cao cách biệt càng lớn</li>
            <li><?php echo s272_note_head('d'); ?>Hoà, nằm giữa khuông</li>
            <li><?php echo s272_note_head('l'); ?>Thua, nốt rơi xuống thấp</li>
            <?php if ($wait) : ?>
                <li><?php echo s272_note_head('rest'); ?>Nhịp nghỉ: nguồn chưa chốt tỷ số</li>
            <?php endif; ?>
        </ul>
    <?php else : ?>
        <?php echo s272_none($club, 'Mùa giải chưa có trận nào, khuông nhạc còn để trống.'); ?>
    <?php endif; ?>

    <?php if ($next['items']) : ?>
        <section class="s272-words">
            <h2>Lời kế tiếp</h2>
            <ol>
                <?php foreach (array_slice($next['items'], 1, 6) as $e) : $foe = s272_rival($e); ?>
                    <li>
                        <?php echo s272_event_open($e, 's272-word'); ?>
                            <strong><?php echo esc_html($foe['name']); ?></strong>
                            <span><?php echo esc_html(($e['side'] === 'home' ? 'sân nhà' : 'sân khách') . ', ' . s272_time('H:i', $e['ts']) . ' ' . mb_strtolower(s272_day_label(s272_time('Y-m-d', $e['ts'])))); ?></span>
                            <small><?php echo esc_html($e['league']['name']); ?></small>
                        <?php echo s272_event_close($e); ?>
                    </li>
                <?php endforeach; ?>
            </ol>
            <p><a class="s272-turn" href="<?php echo esc_url(s272_url('club-next')); ?>">Lật sang lịch đấu cả mùa</a></p>
        </section>
    <?php endif; ?>
</div>

<?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
    <section class="s272-hall">
        <div class="s272-hall-in">
            <div>
                <h2>Dàn đồng ca mười một người</h2>
                <p>Sơ đồ <?php echo esc_html($set['shape'] ?: 'ra sân'); ?> ở trận gặp <?php echo esc_html(s272_rival($sheet['event'])['name']); ?>, <?php echo s272_time('d/m', $sheet['event']['ts']); ?>. Thủ môn đứng hàng sau cùng, tiền đạo sát khán giả.</p>
                <a class="s272-turn" href="<?php echo esc_url(s272_url('club-squad')); ?>">Xem dự bị và điểm từng người</a>
            </div>
            <?php echo s272_choir($set); ?>
        </div>
    </section>
<?php endif; ?>

<div class="s272-song s272-parts-two">
    <section>
        <h2>Vị trí trong dàn bè</h2>
        <?php if ($row) : ?>
            <p>Sau <?php echo (int) $row['pl']; ?> vòng Ngoại hạng Anh, Liverpool thắng <?php echo (int) $row['w']; ?>, hoà <?php echo (int) $row['d']; ?>, thua <?php echo (int) $row['l']; ?>, ghi <?php echo (int) $row['gf']; ?> bàn và để thủng lưới <?php echo (int) $row['ga']; ?> bàn.</p>
            <?php echo s272_rank_table($rank['near'], $main, 0, false); ?>
            <p><a class="s272-turn" href="<?php echo esc_url(s272_url('club-table')); ?>">Mở cả bảng xếp hạng</a></p>
        <?php else : ?>
            <?php echo s272_none($rank['table'], 'Nguồn chưa có bảng xếp hạng của mùa này.'); ?>
        <?php endif; ?>
    </section>
    <?php if ($scorers['items']) : ?>
        <section>
            <h2>Giọng lĩnh xướng</h2>
            <p>Mỗi nốt là một bàn thắng ở Ngoại hạng Anh.<?php echo $scorers['late'] ? ' Nguồn mới tính tới trận thứ ' . (int) $scorers['apps'] . ' của mùa, số thật có thể cao hơn.' : ''; ?></p>
            <ul class="s272-preface">
                <?php foreach (array_slice($scorers['items'], 0, 5) as $p) : ?>
                    <li><?php echo $p['photo'] !== '' ? '<img class="s272-face" src="' . esc_url($p['photo']) . '" alt="" width="48" height="48" loading="lazy" decoding="async">' : ''; ?><div><strong><?php echo esc_html($p['name']); ?></strong><span aria-hidden="true"><?php echo str_repeat('<i></i>', min(30, (int) $p['goals'])); ?></span></div><b><?php echo (int) $p['goals']; ?> bàn</b></li>
                <?php endforeach; ?>
            </ul>
            <p><a class="s272-turn" href="<?php echo esc_url(s272_url('scorers')); ?>">Danh sách ghi bàn cả giải</a></p>
        </section>
    <?php endif; ?>
</div>

<?php if ($clips['items']) : ?>
    <section class="s272-song s272-record">
        <h2>Nghe và xem lại</h2>
        <?php echo s272_video_grid($clips); ?>
        <p><a class="s272-turn" href="<?php echo esc_url(s272_url('club-clips')); ?>">Thêm video về Liverpool</a></p>
    </section>
<?php endif; ?>

<div class="s272-song s272-hymns"><?php echo s272_posts_zone('Viết bên lề bản nhạc', 4); ?></div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s272-prose s272-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

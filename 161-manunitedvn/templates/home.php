<?php
defined('ABSPATH') || exit;

$club = s271_club();
$next = s271_club_next(7);
$done = s271_club_done(60);
$main = s271_club_leagues()[0][0];
$rank = s271_club_rank();
$season = s271_fb_season_name($main, (int) $rank['table']['season']);
$steps = array_values(array_filter($club['items'], fn ($e) => (int) $e['league']['id'] === $main && in_array($e['state'], array('ft', 'unk'), true)));
$late = count(s271_event_pick($steps, 'unk'));
$row = $rank['row'];
$sheet = s271_club_sheet();
$scorers = s271_club_scorers();
$clips = s271_club_clips(5);
$first = $next['items'][0] ?? null;
$cups = array_slice(array_values(array_filter($done['items'], fn ($e) => (int) $e['league']['id'] !== $main)), 0, 6);
?>
<section class="s271-terrace">
    <p class="s271-terrace-year" aria-hidden="true"><?php echo esc_html(substr($season, 2)); ?></p>
    <div class="s271-envelope s271-terrace-top">
        <div>
            <h1>Manchester United, từng bậc của mùa <?php echo esc_html($season); ?></h1>
            <?php if ($steps) : ?>
                <p class="s271-terrace-say">Mỗi bậc là một trận Ngoại hạng Anh, xếp từ đầu mùa. Thắng thì bước cao, hoà bước thấp, thua thì đứng yên. Số dưới chân bậc là điểm cộng dồn.<?php echo $late ? esc_html(' Bậc có dấu hỏi là ' . $late . ' trận nguồn chưa chốt tỷ số, chưa được cộng điểm.') : ''; ?></p>
            <?php endif; ?>
        </div>
        <?php if ($first) : $foe = s271_foe($first); ?>
            <?php echo s271_live('next', s271_event_open($first, 's271-summit') . '<span class="s271-summit-when"><b>' . esc_html($first['state'] === 'live' ? $first['label'] : s271_time('H:i', $first['ts'])) . '</b> ' . esc_html(s271_day_label(s271_time('Y-m-d', $first['ts']))) . '</span><span class="s271-summit-foe">' . s271_logo($foe, 52) . '<span><small>' . ($first['side'] === 'home' ? 'Tiếp trên sân nhà' : 'Làm khách của') . '</small><strong>' . esc_html($foe['name']) . '</strong></span>' . ($first['state'] === 'live' ? '<em>' . esc_html(s271_tally($first)) . '</em>' : '') . '</span><span class="s271-summit-cup">' . esc_html($first['league']['name'] . ($first['round'] !== '' ? ', ' . s271_small_first($first['round']) : '')) . '</span>' . s271_event_close($first), $first['state'] === 'live' || $first['ts'] < time() + 2 * HOUR_IN_SECONDS); ?>
        <?php endif; ?>
    </div>
    <div class="s271-envelope">
        <?php echo $steps ? s271_stair($steps) : s271_none($club, 'Mùa giải chưa có trận nào kết thúc, cầu thang sẽ dựng lên sau vòng đầu.'); ?>
    </div>
</section>

<?php if ($row) : ?>
    <section class="s271-ledge">
        <div class="s271-envelope">
            <p>Bảng Ngoại hạng Anh sau <b><?php echo (int) $row['pl']; ?></b> trận</p>
            <p><b><?php echo (int) $row['w']; ?></b> thắng</p>
            <p><b><?php echo (int) $row['d']; ?></b> hoà</p>
            <p><b><?php echo (int) $row['l']; ?></b> thua</p>
            <p><b><?php echo (int) $row['gf']; ?></b> bàn ghi</p>
            <p><b><?php echo (int) $row['ga']; ?></b> bàn thua</p>
            <p class="s271-ledge-rank"><b><?php echo (int) $row['pts']; ?></b> điểm, hạng <b><?php echo (int) $row['rk']; ?></b></p>
        </div>
    </section>
<?php endif; ?>

<section class="s271-envelope s271-fall">
    <header class="s271-fall-head">
        <h2>Bậc đi xuống sân: các trận tới</h2>
        <a href="<?php echo esc_url(s271_url('club-next')); ?>">Lịch đấu cả mùa<?php echo s271_icon('go', 18); ?></a>
    </header>
    <?php if ($next['items']) : ?>
        <ol class="s271-fall-list">
            <?php foreach (array_slice($next['items'], $first ? 1 : 0, 5) as $e) : $foe = s271_foe($e); ?>
                <li>
                    <?php echo s271_event_open($e, 's271-drop'); ?>
                        <span class="s271-drop-day"><b><?php echo s271_time('d', $e['ts']); ?></b>/<?php echo s271_time('m', $e['ts']); ?></span>
                        <span class="s271-drop-foe"><?php echo s271_logo($foe, 34); ?><strong><?php echo esc_html($foe['name']); ?></strong></span>
                        <span class="s271-drop-more"><?php echo esc_html(($e['side'] === 'home' ? 'Sân nhà' : 'Sân khách') . ', ' . $e['league']['name']); ?></span>
                        <time><?php echo s271_time('H:i', $e['ts']); ?></time>
                    <?php echo s271_event_close($e); ?>
                </li>
            <?php endforeach; ?>
        </ol>
    <?php else : ?>
        <?php echo s271_none($club, 'Các giải chưa xếp trận tiếp theo của đội.'); ?>
    <?php endif; ?>
</section>

<?php if ($cups) : ?>
    <section class="s271-envelope s271-cups">
        <h2>Lối đi bên: cúp và đấu trường châu Âu</h2>
        <div class="s271-cups-row">
            <?php foreach ($cups as $e) : $foe = s271_foe($e); ?>
                <?php echo s271_event_open($e, 's271-vom s271-vom-' . strtolower(s271_club_mark($e))); ?>
                    <b><?php echo esc_html(s271_tally($e)); ?></b>
                    <span><?php echo esc_html($foe['name']); ?></span>
                    <small><?php echo esc_html($e['league']['name'] . ', ' . s271_time('d/m', $e['ts'])); ?></small>
                <?php echo s271_event_close($e); ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<div class="s271-envelope s271-blocks">
    <?php if ($sheet) : $set = $sheet['match']['lineups'][$sheet['side']]; ?>
        <section class="s271-block-a">
            <h2>Khán đài mười một ghế</h2>
            <p>Đội hình <?php echo esc_html($set['shape'] ?: 'ra sân'); ?> trong trận gặp <?php echo esc_html(s271_foe($sheet['event'])['name']); ?> ngày <?php echo s271_time('d/m', $sheet['event']['ts']); ?>. Hàng trên cùng là tuyến tấn công.</p>
            <?php echo s271_stand($set); ?>
            <a class="s271-extra" href="<?php echo esc_url(s271_url('club-squad')); ?>">Dự bị và điểm từng cầu thủ<?php echo s271_icon('go', 18); ?></a>
        </section>
    <?php endif; ?>
    <section class="s271-block-b">
        <h2>Tầng đang đứng</h2>
        <?php if ($rank['near']) : ?>
            <?php echo s271_rank_table($rank['near'], $main, 0, false); ?>
            <a class="s271-extra" href="<?php echo esc_url(s271_url('club-table')); ?>">Bảng xếp hạng đủ các giải<?php echo s271_icon('go', 18); ?></a>
        <?php else : ?>
            <?php echo s271_none($rank['table'], 'Nguồn chưa có bảng xếp hạng của mùa này.'); ?>
        <?php endif; ?>
        <?php if ($scorers['items']) : $top = max(1, (int) $scorers['items'][0]['goals']); ?>
            <h2>Người ghi bàn</h2>
            <?php echo s271_fb_late($scorers); ?>
            <ul class="s271-climb">
                <?php foreach (array_slice($scorers['items'], 0, 5) as $p) : ?>
                    <li><span><?php echo esc_html($p['name']); ?></span><meter min="0" max="<?php echo $top; ?>" value="<?php echo (int) $p['goals']; ?>"><?php echo (int) $p['goals']; ?></meter><b><?php echo (int) $p['goals']; ?></b></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<?php if ($clips['items']) : ?>
    <section class="s271-envelope s271-slideshow">
        <header class="s271-fall-head">
            <h2>Video nhắc tới MU</h2>
            <a href="<?php echo esc_url(s271_url('club-clips')); ?>">Tất cả video<?php echo s271_icon('go', 18); ?></a>
        </header>
        <div class="s271-slideshow-row"><?php echo implode('', array_map('s271_video_card', $clips['items'])); ?></div>
    </section>
<?php endif; ?>

<div class="s271-envelope s271-shelf"><?php echo s271_posts_zone('Ghi chép từ khán đài', 4); ?></div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s271-prose s271-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

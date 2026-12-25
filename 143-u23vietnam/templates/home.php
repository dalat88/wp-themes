<?php
defined('ABSPATH') || exit;

S293_Feed::many(array_merge(array_map(fn ($l) => 'football/leagues/' . $l[0] . '/' . $l[1] . '.json', s293_club_leagues()), array('football/video/news.json', 'football/video/live.json', 'football/video/playlists.json')));
$club = s293_club();
$next = s293_club_next(3)['items'];
$done = s293_club_done(60)['items'];
$n = s293_club_sums($done);
$past = array_slice($done, 0, $next ? 3 : 6);
$heads = s293_fb_scorers(908);
$names = array_slice(array_values(array_filter($heads['items'], fn ($p) => $p['club']['id'] === (int) S293_SITE['club']['id'])), 0, 5);
$three = array_slice($done, 0, 3);
S293_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $three));
$goals = array();
foreach ($three as $e) {
    foreach (s293_fb_match((int) $e['league']['id'], (int) $e['id'])['events'] ?? array() as $g) {
        if ($g['kind'] === 'goal' && $g['side'] === $e['side'] && $g['player'] !== '') {
            $goals[] = array('who' => $g['player'], 'min' => $g['min'], 'them' => $e[$e['side'] === 'home' ? 'away' : 'home']['name']);
        }
    }
}
$clips = s293_clip_list('u ?23', 4);
$clips = $clips['items'] ? $clips : s293_club_clips(4);
?>
<div class="s293-outer s293-host">
    <div class="s293-felt">
        <section class="s293-sheet s293-sheet-notice">
            <h1>U23 Việt Nam</h1>
            <?php if ($next) : ?>
                <?php $left = (int) round((s293_day_ts(s293_time('Y-m-d', $next[0]['ts'])) - s293_day_ts(s293_day())) / DAY_IN_SECONDS); ?>
                <p class="s293-notice-big"><?php echo $next[0]['state'] === 'live' ? 'Đang đá, ' . esc_html($next[0]['label']) : ($left > 0 ? 'Còn ' . $left . ' ngày tới trận kế tiếp' : 'Hôm nay có trận'); ?></p>
                <p><?php echo esc_html($next[0]['home']['name'] . ' gặp ' . $next[0]['away']['name'] . ', ' . s293_time('H:i d/m/Y', $next[0]['ts'])); ?>.</p>
            <?php elseif ($done) : ?>
                <p class="s293-notice-big">Đội đang nghỉ giữa hai đợt tập trung</p>
                <p>Nguồn chưa có trận nào được xếp lịch. Trận gần nhất đá ngày <?php echo esc_html(s293_time('d/m/Y', $done[0]['ts']) . ': ' . $done[0]['home']['name'] . ' ' . s293_event_score($done[0], '-') . ' ' . $done[0]['away']['name']); ?>.</p>
            <?php else : ?>
                <?php echo s293_none($club, 'Nguồn chưa có trận nào của đội.'); ?>
            <?php endif; ?>
            <?php if ($n['pl']) : ?>
                <dl class="s293-tally">
                    <div><dt>trận đã ghi vào sổ</dt><dd><?php echo (int) $n['pl']; ?></dd></div>
                    <div><dt>thắng</dt><dd><?php echo (int) $n['W']; ?></dd></div>
                    <div><dt>hoà</dt><dd><?php echo (int) $n['D']; ?></dd></div>
                    <div><dt>thua</dt><dd><?php echo (int) $n['L']; ?></dd></div>
                </dl>
            <?php endif; ?>
            <p class="s293-notice-go">
                <a class="s293-button" href="<?php echo esc_url(s293_url($next ? 'club-next' : 'club-done')); ?>"><?php echo $next ? 'Xem lịch đấu' : 'Xem mọi kết quả'; ?></a>
            </p>
        </section>
        <?php if ($next) : ?>
            <section class="s293-pins s293-pins-next">
                <h2 class="s293-pilltag">Sắp đá</h2>
                <?php echo implode('', array_map('s293_ui_event', $next)); ?>
            </section>
        <?php endif; ?>
        <?php if ($past) : ?>
            <section class="s293-pins">
                <h2 class="s293-pilltag">Phiếu trận gần đây</h2>
                <?php echo implode('', array_map('s293_ui_event', $past)); ?>
            </section>
        <?php endif; ?>
        <?php if ($done) : ?>
            <section class="s293-sheet s293-sheet-grades">
                <h2>Học bạ từng giải</h2>
                <?php echo s293_reports($done); ?>
                <p class="s293-notehint">T-H-B là số trận thắng, hoà, thua. Trận phân định bằng luân lưu tính là hoà.</p>
            </section>
        <?php endif; ?>
        <?php if ($goals || $names) : ?>
            <section class="s293-sheet s293-sheet-book">
                <h2>Sổ ghi bàn</h2>
                <?php if ($goals) : ?>
                    <h3>Ba trận gần nhất</h3>
                    <ul>
                        <?php foreach ($goals as $g) : ?>
                            <li><b><?php echo esc_html($g['who']); ?></b> <span>phút <?php echo esc_html(rtrim($g['min'], "'")); ?>, gặp <?php echo esc_html($g['them']); ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if ($names) : ?>
                    <h3>Giải U23 Đông Nam Á <?php echo (int) $heads['season']; ?></h3>
                    <ul>
                        <?php foreach ($names as $p) : ?>
                            <li><b><?php echo esc_html($p['name']); ?></b> <span><?php echo (int) $p['goals']; ?> bàn sau <?php echo (int) $p['apps']; ?> trận</span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
    <?php if ($clips['items']) : ?>
        <section class="s293-photos">
            <h2>Góc chiếu phim</h2>
            <?php echo s293_video_grid($clips); ?>
        </section>
    <?php endif; ?>
    <?php echo s293_posts_zone('Bài mới dán', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s293-prose s293-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

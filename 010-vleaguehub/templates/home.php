<?php
defined('ABSPATH') || exit;

$season = s270_fb_league(340);
$table = s270_fb_table(340);
$rows = $table['items'][0]['rows'] ?? array();
$rounds = s270_fb_rounds($season['items']);
$now = $rounds ? s270_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$shown = array_column($set, 'id');
$until = $set ? max(array_column($set, 'ts')) : 0;
$late = array_filter($season['items'], fn ($e) => in_array($e['state'], array('live', 'ns'), true) && $e['ts'] < $until && !in_array($e['id'], $shown, true));
usort($late, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$last = array_slice(array_filter(array_reverse(s270_event_pick($season['items'], 'ft')), fn ($e) => !in_array($e['id'], $shown, true)), 0, 7);
$n = s270_fb_totals($season['items']);
$runs = s270_runs(s270_fb_teams(340)['items']);
usort($runs, fn ($a, $b) => array($b['now'], $b['gf'] - $b['ga']) <=> array($a['now'], $a['gf'] - $a['ga']));
$runs = array_filter(array_slice($runs, 0, 5), fn ($r) => $r['now'] > 1);
$clips = s270_clip_list('v[. -]?league|nam định|thể công|công an hà nội|ho chi minh city|hoàng anh gia lai|hải phòng|sông lam|thanh hóa|hà tĩnh|đà nẵng', 4, 'nữ|women|futsal|u-?\\d\\d');
$top = $rows ? max(array_map(fn ($r) => (int) $r['pts'], $rows)) : 0;
$tuck = $top && (int) ($rows[6]['pts'] ?? $top) < .7 * $top;
?>
<div class="s270-quarter">
    <section class="s270-listrow-houses">
        <div class="s270-holder s270-listrow-head<?php echo $tuck ? ' s270-listrow-tuck' : ''; ?>">
            <h1>V-League</h1>
            <p><?php echo $rows ? 'Dãy phố ' . count($rows) . ' căn. Số nhà là thứ hạng, số trên cửa là điểm, nhà càng cao điểm càng nhiều.' : 'Lịch, kết quả và thứ hạng của bóng đá Việt Nam.'; ?> <a href="<?php echo esc_url(s270_url('standings')); ?>">Bảng xếp hạng</a></p>
        </div>
        <div class="s270-holder">
            <?php if ($rows) : ?>
                <ol class="s270-houses"><?php foreach ($rows as $i => $r) { echo s270_house($r, $i, $top); } ?></ol>
            <?php else : ?>
                <?php echo s270_none($table, 'Mùa mới chưa xếp được số nhà.'); ?>
            <?php endif; ?>
        </div>
        <div class="s270-kerb"></div>
    </section>
    <div class="s270-holder s270-quarter-body">
        <?php if ($late) : ?>
            <section>
                <header class="s270-quarter-head">
                    <h2>Đá bù trước vòng tới</h2>
                </header>
                <?php echo s270_live('late', '<div class="s270-fronts">' . implode('', array_map('s270_ui_event', $late)) . '</div>', (bool) array_filter($late, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)); ?>
            </section>
        <?php endif; ?>
        <section>
            <header class="s270-quarter-head">
                <h2><?php echo esc_html($now !== '' ? $now : 'Vòng tới'); ?>, nhà nào gặp nhà nào</h2>
                <p>Mùa <?php echo esc_html(s270_fb_season_name(340, $season['season'])); ?>. <a href="<?php echo esc_url(s270_url('rounds')); ?>">Vòng khác</a></p>
            </header>
            <?php echo $set ? s270_live('round', s270_stamp($season) . '<div class="s270-fronts">' . implode('', array_map('s270_ui_event', $set)) . '</div>', (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s270_none($season, 'Ban tổ chức chưa có lịch vòng tới trong nguồn.'); ?>
        </section>
        <div class="s270-quarter-pair">
            <?php if ($last) : ?>
                <section>
                    <header class="s270-quarter-head">
                        <h2><?php echo s270_event_pick($set, 'ft') ? 'Kết quả trước đó' : 'Vừa tan trận'; ?></h2>
                    </header>
                    <div class="s270-fronts-slim"><?php echo implode('', array_map('s270_ui_event', $last)); ?></div>
                </section>
            <?php endif; ?>
            <?php if ($runs) : ?>
                <section class="s270-lit">
                    <h2>Nhà đang đỏ đèn</h2>
                    <p>Mỗi chiếc đèn lồng là một trận chưa thua liền tới nay.</p>
                    <ol>
                        <?php foreach ($runs as $r) : ?>
                            <li><?php echo s270_who($r['team'], 26); ?><?php echo s270_lanterns((int) $r['now']); ?><b><?php echo (int) $r['now']; ?> trận</b></li>
                        <?php endforeach; ?>
                    </ol>
                    <p><a href="<?php echo esc_url(s270_url('records')); ?>">Các chuỗi khác của mùa</a></p>
                </section>
            <?php endif; ?>
        </div>
        <?php if ($n['done']) : ?>
            <section class="s270-signal">
                <ul class="s270-signal-lamps">
                    <li><b><?php echo round(100 * $n['home'] / $n['done']); ?>%</b></li>
                    <li><b><?php echo round(100 * $n['draw'] / $n['done']); ?>%</b></li>
                    <li><b><?php echo round(100 * $n['away'] / $n['done']); ?>%</b></li>
                </ul>
                <div>
                    <h2>Đèn xanh cho chủ nhà?</h2>
                    <p><b><?php echo (int) $n['home']; ?></b> trận chủ nhà thắng, <b><?php echo (int) $n['draw']; ?></b> trận hoà, <b><?php echo (int) $n['away']; ?></b> trận đội khách lấy đủ ba điểm. Cả mùa đã có <b><?php echo (int) $n['goals']; ?></b> bàn sau <?php echo (int) $n['done']; ?> trận, tức <?php echo esc_html(s270_number($n['goals'] / $n['done'], 2)); ?> bàn mỗi trận.</p>
                    <p><a href="<?php echo esc_url(s270_url('stats')); ?>">Thống kê từng đội</a></p>
                </div>
            </section>
        <?php endif; ?>
        <?php if ($clips['items']) : ?>
            <section>
                <header class="s270-quarter-head">
                    <h2>Màn hình quán đầu ngõ</h2>
                </header>
                <div class="s270-video-grid"><?php echo implode('', array_map('s270_video_card', $clips['items'])); ?></div>
            </section>
        <?php endif; ?>
        <?php echo s270_posts_zone('Chuyện phố', 4); ?>
    </div>
    <?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
        <div class="s270-prose s270-reading"><?php echo apply_filters('the_content', $copy); ?></div>
    <?php endif; ?>
</div>

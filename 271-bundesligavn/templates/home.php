<?php
defined('ABSPATH') || exit;

$season = s266_fb_league(78);
$table = s266_fb_table(78);
$rows = $table['items'][0]['rows'] ?? array();
$rounds = s266_fb_rounds($season['items']);
$names = array_map('strval', array_keys($rounds));
$now = $rounds ? s266_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$before = (string) ($names[(int) array_search($now, $names, true) - 1] ?? '');
$last = s266_event_pick($rounds[$before] ?? array(), 'ft');
$n = s266_fb_totals($season['items']);
$scorers = s266_fb_scorers(78);
$clips = s266_clip_list('bundesliga|bayern|dortmund|leverkusen|leipzig', 4, 'nữ|women|zweite|2\\. ?bundesliga|futsal');
$gears = s266_gearbox($rounds, $now, $rows, $set);
?>
<div class="s266-shellbox s266-sheet">
    <section class="s266-general">
        <div class="s266-general-words">
            <h1>Bundesliga</h1>
            <p><?php echo esc_html(get_bloginfo('description')); ?></p>
            <dl>
                <div><dt>Mùa giải</dt><dd><?php echo esc_html(s266_fb_season_name(78, $season['season'])); ?></dd></div>
                <?php if ($n['done']) : ?>
                    <div><dt>Đã đá</dt><dd><?php echo (int) $n['done']; ?> trận</dd></div>
                    <div><dt>Bàn thắng</dt><dd><?php echo (int) $n['goals']; ?></dd></div>
                    <div><dt>Bàn mỗi trận</dt><dd><?php echo esc_html(s266_number($n['goals'] / $n['done'], 2)); ?></dd></div>
                <?php endif; ?>
                <?php if ($rows) : ?>
                    <div><dt>Dẫn đầu</dt><dd><?php echo esc_html($rows[0]['team']['name']); ?></dd></div>
                <?php endif; ?>
            </dl>
        </div>
        <?php echo $gears; ?>
    </section>
    <section>
        <header class="s266-part-label">
            <h2><?php echo esc_html($now !== '' ? $now . ', ghép cặp' : 'Vòng tới'); ?></h2>
            <p>Giờ Việt Nam. <a href="<?php echo esc_url(s266_url('rounds')); ?>">Mở vòng khác</a></p>
        </header>
        <?php echo $set ? s266_live('round', s266_stamp($season) . '<div class="s266-joints">' . implode('', array_map('s266_ui_event', $set)) . '</div>', (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s266_none($season, 'Nguồn chưa xếp cặp cho vòng tới.'); ?>
    </section>
    <section>
        <header class="s266-part-label">
            <h2>Bảng kê điểm số</h2>
            <p>Đoạn đo càng dài, đội càng nhiều điểm. <a href="<?php echo esc_url(s266_url('standings')); ?>">Bảng riêng</a></p>
        </header>
        <?php echo $rows ? s266_state($table, '') . s266_rank_table($table['items'][0], 78) : s266_none($table, 'Mùa này chưa có điểm để kê.'); ?>
    </section>
    <div class="s266-details">
        <?php if ($n['done']) : ?>
            <section class="s266-detail">
                <h2>Mặt cắt mùa giải</h2>
                <?php echo s266_shaft($n); ?>
                <h3>Tỷ số gặp nhiều nhất</h3>
                <ul class="s266-fits">
                    <?php foreach (array_slice($n['scores'], 0, 4, true) as $score => $times) : ?>
                        <li><span><?php echo esc_html((string) $score); ?></span><?php echo s266_size_line(100 * $times / max($n['scores']), $times . ' trận'); ?></li>
                    <?php endforeach; ?>
                </ul>
                <p><a href="<?php echo esc_url(s266_url('stats')); ?>">Số đo của từng đội</a></p>
            </section>
        <?php endif; ?>
        <?php if ($scorers['items']) : ?>
            <section class="s266-detail">
                <h2>Thanh răng ghi bàn</h2>
                <ol class="s266-racks">
                    <?php foreach (array_slice($scorers['items'], 0, 5) as $p) : ?>
                        <li><span><?php echo esc_html($p['name']); ?> <small><?php echo esc_html($p['club']['name']); ?></small></span><span class="s266-racks-bar"><?php echo s266_rack((int) $p['goals']); ?><b><?php echo (int) $p['goals']; ?></b></span></li>
                    <?php endforeach; ?>
                </ol>
                <p>Một răng là một bàn. <?php echo $scorers['late'] ? 'Nguồn mới tính tới trận thứ ' . (int) $scorers['apps'] . ' của mỗi cầu thủ. ' : ''; ?><a href="<?php echo esc_url(s266_url('scorers')); ?>">Cả danh sách</a></p>
            </section>
        <?php endif; ?>
    </div>
    <?php if ($last) : ?>
        <section>
            <header class="s266-part-label">
                <h2><?php echo esc_html($before); ?> đã nghiệm thu</h2>
            </header>
            <div class="s266-joints"><?php echo implode('', array_map('s266_ui_event', $last)); ?></div>
        </section>
    <?php endif; ?>
    <?php if ($clips['items']) : ?>
        <section>
            <header class="s266-part-label">
                <h2>Chạy thử trên video</h2>
                <p><a href="<?php echo esc_url(s266_url('highlights')); ?>">Thêm video</a></p>
            </header>
            <div class="s266-video-grid"><?php echo implode('', array_map('s266_video_card', $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s266_posts_zone('Thuyết minh kèm bản vẽ', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s266-prose s266-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

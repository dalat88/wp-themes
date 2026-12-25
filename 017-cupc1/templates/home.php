<?php
defined('ABSPATH') || exit;

$season = s262_fb_league(2);
$table = s262_fb_table(2);
$rounds = array_filter(s262_fb_rounds($season['items']), fn ($name) => !preg_match('/loại|^Play-off$/u', (string) $name), ARRAY_FILTER_USE_KEY);
$now = $rounds ? s262_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$open = s262_event_pick($set, 'ns') ?: s262_event_pick($set, 'live');
$names = array_map('strval', array_keys($rounds));
$before = (string) ($names[(int) array_search($now, $names, true) - 1] ?? '');
$last = s262_event_pick($rounds[$before] ?? array(), 'ft');
$rows = $table['items'][0]['rows'] ?? array();
$wings = array('one' => array(), 'two' => array(), '' => array());
foreach ($rows as $r) {
    $wings[isset($wings[$r['zone'][0]]) ? $r['zone'][0] : ''][] = $r;
}
$scorers = s262_fb_scorers(2);
[, $past] = S262_CHAMPIONS['Cúp C1 châu Âu từ năm 2000'];
$final = s262_final_now(2, 2025);
$hall = $final ? array(2026 => array(array('Paris Saint Germain' => 'Paris Saint-Germain')[$final[0]] ?? $final[0], $final[1])) + $past : $past;
$titles = array_count_values(array_column($hall, 0));
arsort($titles);
$clips = s262_clip_list('champions league|cúp c1', 4, 'league two|afc|châu á|sailors|nữ|women|futsal');
?>
<section class="s262-nave">
    <svg class="s262-nave-arches" viewBox="0 0 1200 760" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><path d="M40 760V430a560 430 0 0 1 1120 0v330M150 760V440a450 350 0 0 1 900 0v320M250 760V450a350 280 0 0 1 700 0v310M338 760V460a262 218 0 0 1 524 0v300M412 760V470a188 164 0 0 1 376 0v290M474 760V480a126 118 0 0 1 252 0v280"/></svg>
    <div class="s262-nave-say">
        <h1>Cúp C1 châu Âu</h1>
        <p><?php echo $now !== '' ? esc_html('Mùa ' . s262_fb_season_name(2, $season['season']) . ($open && count($open) === count($set) ? ' sắp tới ' : ' đang ở ') . s262_small_first(s262_stage_short($now)) . '. ' . ($open ? 'Trận sớm nhất lúc ' . s262_time('H:i', min(array_column($open, 'ts'))) . ' ngày ' . s262_time('d/m', min(array_column($open, 'ts'))) . ', giờ Việt Nam.' : 'Các trận đã đá xong.')) : 'Lịch, thứ hạng và kết quả của từng lượt trận.'; ?></p>
    </div>
    <?php echo $rounds ? s262_vault_doors($rounds, $now) : s262_none($season, 'Nguồn chưa có lịch của mùa này.'); ?>
</section>
<?php if ($set) : ?>
    <section class="s262-envelope s262-chamber">
        <header>
            <h2>Bên trong <?php echo esc_html(s262_small_first(s262_stage_short($now))); ?></h2>
            <p><?php echo count($set); ?> trận của lượt này, giờ Việt Nam.<?php echo $set[0]['url'] !== '' ? ' Bấm vào một ô để xem đội hình và đối đầu.' : ''; ?></p>
        </header>
        <?php echo s262_live('round', s262_stamp($season) . s262_state($season, '') . '<div class="s262-niches">' . implode('', array_map('s262_ui_event', $set)) . '</div>', (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)); ?>
    </section>
<?php endif; ?>
<?php if ($last) : ?>
    <section class="s262-envelope s262-echo">
        <h2>Kết quả <?php echo esc_html(s262_small_first(s262_stage_short($before))); ?></h2>
        <ul>
            <?php foreach ($last as $e) : ?>
                <li><?php echo s262_event_open($e, 's262-echo-row'); ?><span<?php echo $e['home']['win'] ? ' class="s262-echo-won"' : ''; ?>><?php echo esc_html($e['home']['name']); ?></span><b><?php echo esc_html(s262_event_score($e, '-')); ?></b><span<?php echo $e['away']['win'] ? ' class="s262-echo-won"' : ''; ?>><?php echo esc_html($e['away']['name']); ?></span><?php echo s262_event_close($e); ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
<section class="s262-envelope s262-wings">
    <header>
        <h2>Ba mươi sáu đội, ba tầng</h2>
        <a href="<?php echo esc_url(s262_url('standings')); ?>">Bảng đầy đủ</a>
    </header>
    <?php
    echo $rows
        ? s262_state($table, '') . '<div class="s262-wing-set">' . s262_wing('Vào thẳng vòng 1/8', 'Tám đội đầu nghỉ vòng play-off.', $wings['one'], 'top') . s262_wing('Đá play-off', 'Hạng 9 tới 24 đá hai lượt để giành tám suất còn lại.', $wings['two'], 'mid') . s262_wing('Dừng bước', 'Từ hạng 25 trở xuống, hết vòng phân hạng là hết mùa châu Âu.', $wings[''], 'low') . '</div><p class="s262-wings-key">Cột giữa là hiệu số, cột cuối là điểm.</p>'
        : s262_none($table, 'Vòng phân hạng chưa bắt đầu nên chưa có thứ hạng.');
    ?>
</section>
<?php if ($scorers['items']) : ?>
    <section class="s262-envelope s262-statues">
        <h2>Người ghi bàn</h2>
        <ol>
            <?php foreach (array_slice($scorers['items'], 0, 5) as $p) : ?>
                <li>
                    <span><?php if ($p['photo'] !== '') : ?><img src="<?php echo esc_url($p['photo']); ?>" alt="" width="150" height="150" loading="lazy" decoding="async"><?php else : echo s262_icon('user', 64); endif; ?></span>
                    <b><?php echo (int) $p['goals']; ?> bàn</b>
                    <h3><?php echo esc_html($p['name']); ?></h3>
                    <p><?php echo esc_html($p['club']['name'] . ', ' . (int) $p['apps'] . ' trận'); ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
        <p class="s262-notehint"><?php echo $scorers['late'] ? 'Nguồn mới chốt số bàn sau ' . (int) $scorers['apps'] . ' trận. ' : ''; ?><a href="<?php echo esc_url(s262_url('scorers')); ?>">Xem cả danh sách ghi bàn</a></p>
    </section>
<?php endif; ?>
<section class="s262-envelope s262-lineage">
    <div>
        <h2>Vô địch từ năm 2000</h2>
        <p><?php echo esc_html(array_key_first($titles) . ' nâng cúp ' . reset($titles) . ' lần trong quãng này, nhiều hơn mọi đội khác.'); ?></p>
    </div>
    <ol>
        <?php foreach ($hall as $year => [$first, $second]) : ?>
            <li><time><?php echo (int) $year; ?></time><b><?php echo esc_html($first); ?></b><small>thắng <?php echo esc_html($second); ?></small></li>
        <?php endforeach; ?>
    </ol>
</section>
<?php if ($clips['items']) : ?>
    <section class="s262-envelope s262-windows">
        <h2>Video cúp C1</h2>
        <div class="s262-video-grid"><?php echo implode('', array_map('s262_video_card', $clips['items'])); ?></div>
    </section>
<?php endif; ?>
<div class="s262-envelope"><?php echo s262_posts_zone('Bia ghi', 4); ?></div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s262-prose s262-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

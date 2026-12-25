<?php
defined('ABSPATH') || exit;

$season = s261_fb_league(39);
$table = s261_fb_table(39);
$rows = $table['items'][0]['rows'] ?? array();
$rounds = s261_fb_rounds($season['items']);
$now = $rounds ? s261_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$done = array_reverse(array_slice(s261_event_pick($season['items'], 'ft'), -8));
$n = s261_fb_totals($season['items']);
$scorers = s261_fb_scorers(39);
$towns = $rows ? s261_towns($season['items'], $rows) : array();
$clips = s261_clip_list('premier league|ngoại hạng anh', 4);
$year = s261_fb_season_name(39, $season['season']);
?>
<section class="s261-isle">
    <div class="s261-inland">
        <h1>Ngoại hạng Anh</h1>
        <p class="s261-inland-lead">Mùa <?php echo esc_html($year); ?>. <?php echo $now !== '' ? esc_html($now . ' có ' . count($set) . ' trận, bắt đầu ' . s261_time('H:i d/m', min(array_column($set, 'ts'))) . ' giờ Việt Nam.') : ''; ?></p>
        <?php if ($towns) : ?>
            <ol class="s261-towns"><?php echo implode('', array_map('s261_town', array_map('strval', array_keys($towns)), $towns)); ?></ol>
            <p class="s261-inland-note">Số trong chấm hồng là thứ hạng. Đội được gom theo thành phố của sân nhà ghi trong nguồn; sơ đồ không theo toạ độ thật.</p>
        <?php endif; ?>
    </div>
    <div class="s261-seaside">
        <header>
            <h2>Bảng xếp hạng</h2>
            <a class="s261-section-link" href="<?php echo esc_url(s261_url('standings')); ?>">Đủ thắng, hoà, thua<?php echo s261_icon('go', 16); ?></a>
        </header>
        <?php echo $rows ? s261_state($table, '') . s261_rank_table($table['items'][0], 39, 0, false) . s261_rank_keys($table['items'][0]) : s261_none($table, 'Mùa mới chưa có bảng điểm.'); ?>
    </div>
</section>
<div class="s261-shellbox s261-harbour">
    <section class="s261-crossing">
        <header class="s261-crossing-head">
            <h2>Lịch đấu <?php echo esc_html(s261_small_first($now !== '' ? $now : 'Ngoại hạng Anh')); ?></h2>
            <a class="s261-section-link" href="<?php echo esc_url(s261_url('rounds')); ?>">Chọn vòng khác<?php echo s261_icon('go', 16); ?></a>
        </header>
        <?php
        $html = '';
        foreach (s261_event_days($set) as $day => $items) {
            $html .= '<section class="s261-tide"><h3>' . esc_html(s261_day_label($day)) . '</h3><div>' . implode('', array_map('s261_ui_event', $items)) . '</div></section>';
        }
        echo $html !== '' ? s261_live('round', s261_stamp($season) . $html, (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s261_none($season, 'Nguồn chưa xếp lịch vòng tới.');
        ?>
    </section>
    <?php if ($done) : ?>
        <section class="s261-logbook">
            <h2>Kết quả mới nhất</h2>
            <div><?php echo implode('', array_map('s261_ui_event', $done)); ?></div>
        </section>
    <?php endif; ?>
    <?php if ($scorers['items']) : ?>
        <section class="s261-mast">
            <header>
                <h2>Vua phá lưới</h2>
                <a class="s261-section-link" href="<?php echo esc_url(s261_url('scorers')); ?>">Cả danh sách<?php echo s261_icon('go', 16); ?></a>
            </header>
            <ol>
                <?php foreach (array_slice($scorers['items'], 0, 6) as $p) : ?>
                    <li>
                        <b><?php echo (int) $p['goals']; ?></b>
                        <span><?php echo esc_html($p['name']); ?><small><?php echo esc_html($p['club']['name'] . ', ' . (int) $p['apps'] . ' trận'); ?></small></span>
                        <meter min="0" max="<?php echo (int) $scorers['items'][0]['goals']; ?>" value="<?php echo (int) $p['goals']; ?>"><?php echo (int) $p['goals']; ?> bàn</meter>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php if ($scorers['late']) : ?>
                <p class="s261-helpline">Nguồn mới chốt số bàn sau <?php echo (int) $scorers['apps']; ?> trận, trong khi có đội đã đá <?php echo (int) $scorers['late']; ?> trận.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>
    <?php if ($n['done']) : ?>
        <section class="s261-sounding">
            <h2>Đo mùa giải sau <?php echo (int) $n['done']; ?> trận</h2>
            <dl>
                <div><dt>bàn mỗi trận</dt><dd><?php echo s261_number($n['goals'] / $n['done'], 2); ?></dd></div>
                <div><dt>chủ nhà thắng</dt><dd><?php echo round(100 * $n['home'] / $n['done']); ?>%</dd></div>
                <div><dt>hoà</dt><dd><?php echo round(100 * $n['draw'] / $n['done']); ?>%</dd></div>
                <div><dt>tỷ số gặp nhiều nhất</dt><dd><?php echo esc_html((string) array_key_first($n['scores'])); ?></dd></div>
            </dl>
            <p><a href="<?php echo esc_url(s261_url('stats')); ?>">Số liệu từng đội</a> và <a href="<?php echo esc_url(s261_url('records')); ?>">các kỷ lục của mùa</a></p>
        </section>
    <?php endif; ?>
    <?php if ($clips['items']) : ?>
        <section class="s261-spyglass">
            <h2>Video Ngoại hạng Anh</h2>
            <div class="s261-video-grid"><?php echo implode('', array_map('s261_video_card', $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s261_posts_zone('Thư trong chai', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s261-prose s261-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

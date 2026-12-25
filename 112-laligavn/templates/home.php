<?php
defined('ABSPATH') || exit;

$season = s264_fb_league(140);
$table = s264_fb_table(140);
$rows = $table['items'][0]['rows'] ?? array();
$rounds = s264_fb_rounds($season['items']);
$now = $rounds ? s264_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$done = array_reverse(array_slice(s264_event_pick($season['items'], 'ft'), -10));
$n = s264_fb_totals($season['items']);
$scorers = s264_fb_scorers(140);
$clips = s264_clip_list('\\bla ?liga|el cl[aá]sico', 4, 'nữ|women|futsal|bóng rổ');
?>
<section class="s264-coverpic">
    <?php echo $rows ? s264_abanico($rows) : '<div class="s264-coverpic-gap">' . s264_state($table, 'Mùa mới chưa có điểm số để mở quạt.') . '</div>'; ?>
    <div class="s264-coverpic-sun">
        <h1>La Liga</h1>
        <p>mùa <?php echo esc_html(s264_fb_season_name(140, $season['season'])); ?></p>
    </div>
</section>
<?php if ($rows) : ?>
    <ul class="s264-coverpic-key">
        <?php
        $zones = array();
        foreach ($rows as $r) {
            $zones[$r['zone'][0] ?: 'plain'] = $r['zone'][1] ?: 'Giữa bảng';
        }
        foreach ($zones as $kind => $name) {
            echo '<li class="s264-key-' . esc_attr($kind) . '">' . esc_html($name) . '</li>';
        }
        ?>
        <li>Nan càng dài, đội càng nhiều điểm</li>
    </ul>
<?php endif; ?>
<div class="s264-holder s264-programme">
    <section class="s264-acts">
        <header>
            <h2>Lịch <?php echo esc_html(s264_small_first($now !== '' ? $now : 'La Liga')); ?></h2>
            <a class="s264-section-link" href="<?php echo esc_url(s264_url('rounds')); ?>">Đủ 38 vòng<?php echo s264_icon('go', 16); ?></a>
        </header>
        <?php
        $html = '';
        foreach (s264_event_days($set) as $day => $items) {
            $html .= '<section class="s264-act"><h3>' . esc_html(s264_day_label($day)) . '</h3>' . implode('', array_map('s264_ui_event', $items)) . '</section>';
        }
        echo $html !== '' ? s264_live('round', s264_stamp($season) . '<div class="s264-act-set">' . $html . '</div>', (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s264_none($season, 'Nguồn chưa xếp lịch vòng tới.');
        ?>
    </section>
    <?php if ($done) : ?>
        <section class="s264-encore">
            <h2>Mười trận vừa đá</h2>
            <div><?php echo implode('', array_map('s264_ui_event', $done)); ?></div>
        </section>
    <?php endif; ?>
</div>
<section class="s264-dance">
    <div class="s264-holder">
        <?php if ($n['done']) : ?>
            <div class="s264-dance-share">
                <h2>Sân nhà lợi bao nhiêu?</h2>
                <?php echo s264_share_fan($n); ?>
                <ul class="s264-share-key"><li class="s264-share-key-home">chủ nhà thắng</li><li class="s264-share-key-draw">hoà</li><li class="s264-share-key-away">khách thắng</li></ul>
                <p>Tính trên <?php echo (int) $n['done']; ?> trận đã đá, trung bình <?php echo s264_number($n['goals'] / $n['done'], 2); ?> bàn mỗi trận. <a href="<?php echo esc_url(s264_url('stats')); ?>">Số liệu từng đội</a></p>
            </div>
        <?php endif; ?>
        <?php if ($scorers['items']) : ?>
            <div class="s264-dance-stars">
                <h2>Vua phá lưới</h2>
                <ol>
                    <?php foreach (array_slice($scorers['items'], 0, 6) as $p) : ?>
                        <li><b><?php echo (int) $p['goals']; ?></b><span><?php echo esc_html($p['name']); ?><small><?php echo esc_html($p['club']['name']); ?></small></span></li>
                    <?php endforeach; ?>
                </ol>
                <p><?php echo $scorers['late'] ? 'Nguồn mới chốt số bàn sau ' . (int) $scorers['apps'] . ' trận. ' : ''; ?><a href="<?php echo esc_url(s264_url('scorers')); ?>">Cả danh sách</a></p>
            </div>
        <?php endif; ?>
    </div>
</section>
<div class="s264-holder s264-programme">
    <?php if ($rows) : ?>
        <section class="s264-ledger">
            <header>
                <h2>Bảng xếp hạng La Liga</h2>
                <a class="s264-section-link" href="<?php echo esc_url(s264_url('standings')); ?>">Mở trang riêng<?php echo s264_icon('go', 16); ?></a>
            </header>
            <?php echo s264_rank_table($table['items'][0], 140); ?>
        </section>
    <?php endif; ?>
    <?php if ($clips['items']) : ?>
        <section class="s264-cinema">
            <h2>Video bóng đá Tây Ban Nha</h2>
            <div class="s264-video-grid"><?php echo implode('', array_map('s264_video_card', $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s264_posts_zone('Tờ rơi', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s264-prose s264-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

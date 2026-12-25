<?php
defined('ABSPATH') || exit;

$season = s267_fb_league(61);
$table = s267_fb_table(61);
$rows = $table['items'][0]['rows'] ?? array();
$rounds = s267_fb_rounds($season['items']);
$names = array_map('strval', array_keys($rounds));
$now = $rounds ? s267_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$before = (string) ($names[(int) array_search($now, $names, true) - 1] ?? '');
$last = s267_event_pick($rounds[$before] ?? array(), 'ft');
$n = s267_fb_totals($season['items']);
$scorers = s267_fb_scorers(61);
$clips = s267_clip_list('ligue ?1|psg|paris saint|marseille|monaco', 4, 'nữ|women|uber eats');
?>
<div class="s267-holder s267-shop">
    <section class="s267-window">
        <header>
            <h1>Ligue 1</h1>
            <p>Tủ kính xếp theo bảng điểm mùa <?php echo esc_html(s267_fb_season_name(61, $season['season'])); ?>. Giá ghi trên thẻ là số điểm. <a href="<?php echo esc_url(s267_url('standings')); ?>">Bảng đủ cột</a></p>
        </header>
        <?php if ($rows) : ?>
            <?php echo s267_state($table, ''); ?>
            <div class="s267-cabinet">
                <?php foreach (s267_shelves($rows) as $shelf => $items) : ?>
                    <section>
                        <h2><?php echo esc_html((string) $shelf); ?></h2>
                        <ol class="s267-tray-row<?php echo count($items) > 7 ? ' s267-tray-many' : ''; ?>"><?php echo implode('', array_map('s267_pastry', $items)); ?></ol>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <?php echo s267_none($table, 'Tủ kính trống: mùa mới chưa có điểm.'); ?>
        <?php endif; ?>
    </section>
    <section>
        <header class="s267-shop-head">
            <h2><?php echo esc_html($now !== '' ? $now . ' gói sẵn' : 'Vòng tới'); ?></h2>
            <p>Giờ Việt Nam ghi trên nhãn. <a href="<?php echo esc_url(s267_url('rounds')); ?>">Chọn vòng khác</a></p>
        </header>
        <?php echo $set ? s267_live('round', s267_stamp($season) . '<div class="s267-boxes">' . implode('', array_map('s267_box', $set)) . '</div>', (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s267_none($season, 'Nguồn chưa có cặp đấu nào để gói.'); ?>
    </section>
    <?php if ($scorers['items']) : ?>
        <section class="s267-sweet">
            <header class="s267-shop-head">
                <h2>Macaron của các chân sút</h2>
                <p>Mỗi chiếc là một bàn. <?php echo $scorers['late'] ? 'Nguồn mới đếm hết trận thứ ' . (int) $scorers['apps'] . '. ' : ''; ?><a href="<?php echo esc_url(s267_url('scorers')); ?>">Xem đủ tên</a></p>
            </header>
            <ol><?php echo implode('', array_map('s267_macarons', array_slice($scorers['items'], 0, 6))); ?></ol>
        </section>
    <?php endif; ?>
    <div class="s267-shop-pair">
        <?php if ($last) : ?>
            <section>
                <header class="s267-shop-head">
                    <h2><?php echo esc_html($before); ?> đã giao</h2>
                </header>
                <div class="s267-orders"><?php echo implode('', array_map('s267_ui_event', $last)); ?></div>
            </section>
        <?php endif; ?>
        <?php if ($n['done']) : ?>
            <section>
                <header class="s267-shop-head">
                    <h2>Cắt chiếc tart mùa này</h2>
                </header>
                <?php echo s267_tart($n); ?>
                <ul class="s267-slices">
                    <li class="s267-slice-home">Chủ nhà thắng <b><?php echo (int) $n['home']; ?></b></li>
                    <li class="s267-slice-draw">Hoà <b><?php echo (int) $n['draw']; ?></b></li>
                    <li class="s267-slice-away">Khách thắng <b><?php echo (int) $n['away']; ?></b></li>
                </ul>
                <p class="s267-slices-note"><?php echo (int) $n['done']; ?> trận, <?php echo (int) $n['goals']; ?> bàn, trung bình <?php echo esc_html(s267_number($n['goals'] / $n['done'], 2)); ?> bàn một trận. <a href="<?php echo esc_url(s267_url('stats')); ?>">Thống kê từng đội</a></p>
            </section>
        <?php endif; ?>
    </div>
    <?php if ($clips['items']) : ?>
        <section>
            <header class="s267-shop-head">
                <h2>Nhìn vào bếp</h2>
            </header>
            <div class="s267-video-grid"><?php echo implode('', array_map('s267_video_card', $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s267_posts_zone('Sổ tay người thợ', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s267-prose s267-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

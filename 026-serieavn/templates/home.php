<?php
defined('ABSPATH') || exit;

$season = s265_fb_league(135);
$table = s265_fb_table(135);
$rows = $table['items'][0]['rows'] ?? array();
$rounds = s265_fb_rounds($season['items']);
$names = array_map('strval', array_keys($rounds));
$now = $rounds ? s265_fb_round_now($rounds) : '';
$set = $rounds[$now] ?? array();
$before = (string) ($names[(int) array_search($now, $names, true) - 1] ?? '');
$last = s265_event_pick($rounds[$before] ?? array(), 'ft');
$n = s265_fb_totals($season['items']);
$m = s265_fb_totals($last);
$scorers = s265_fb_scorers(135);
$clips = s265_clip_list('serie ?a\\b|calcio', 3, 'nữ|women|brazil');
?>
<div class="s265-casing s265-caffe">
    <header class="s265-caffe-title">
        <p>Mùa <?php echo esc_html(s265_fb_season_name(135, $season['season'])); ?></p>
        <h1>Serie A</h1>
        <p><?php echo esc_html($now !== '' ? $now . ', ' . count($set) . ' trận' : 'Bóng đá Ý'); ?></p>
    </header>
    <?php if ($rows) : ?>
        <section class="s265-initial-cups" aria-label="Bốn đội dẫn đầu">
            <ol><?php echo implode('', array_map('s265_cup_top', array_slice($rows, 0, 4))); ?></ol>
        </section>
    <?php endif; ?>
    <section class="s265-menulist-card">
        <h2>Thực đơn xếp hạng</h2>
        <?php if ($rows) : ?>
            <?php echo s265_state($table, ''); ?>
            <div class="s265-menulist-cols">
                <?php foreach (s265_courses($rows) as $course => $items) : ?>
                    <section>
                        <h3><?php echo esc_html((string) $course); ?></h3>
                        <ol>
                            <?php foreach ($items as $r) : ?>
                                <li><i><?php echo (int) $r['rk']; ?></i><?php echo s265_who($r['team'], 22); ?><span class="s265-dots"></span><small><?php echo (int) $r['w'] . '-' . (int) $r['d'] . '-' . (int) $r['l']; ?></small><b><?php echo (int) $r['pts']; ?></b></li>
                            <?php endforeach; ?>
                        </ol>
                    </section>
                <?php endforeach; ?>
            </div>
            <p class="s265-menulist-foot">Số nhỏ là trận thắng, hoà, thua. Số đậm là điểm. <a href="<?php echo esc_url(s265_url('standings')); ?>">Bảng có bàn thắng và phong độ</a></p>
        <?php else : ?>
            <?php echo s265_none($table, 'Mùa mới chưa có điểm để lên thực đơn.'); ?>
        <?php endif; ?>
    </section>
    <section class="s265-slips-zone">
        <header>
            <h2>Đơn đặt <?php echo esc_html(s265_small_first($now !== '' ? $now : 'vòng tới')); ?></h2>
            <p>Mỗi hoá đơn là một ngày đấu, giờ Việt Nam. <a href="<?php echo esc_url(s265_url('rounds')); ?>">Xem vòng khác</a></p>
        </header>
        <?php echo $set ? s265_live('round', s265_stamp($season) . '<div class="s265-slips">' . s265_by_day($set) . '</div>', (bool) array_filter($set, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)) : s265_none($season, 'Nguồn chưa xếp lịch vòng tới.'); ?>
    </section>
    <div class="s265-plank-pair">
        <?php if ($last) : ?>
            <section class="s265-slip s265-slip-paid">
                <header class="s265-family-head"><h2 class="s265-family-name">Kết quả <?php echo esc_html(s265_small_first($before)); ?></h2></header>
                <?php echo implode('', array_map('s265_ui_event', $last)); ?>
                <p class="s265-slip-sum"><span>Tổng số bàn</span><b><?php echo (int) $m['goals']; ?></b></p>
            </section>
        <?php endif; ?>
        <div>
            <?php if ($n['done']) : ?>
                <section class="s265-recipe">
                    <?php echo s265_glass($n); ?>
                    <div>
                        <h2>Công thức một mùa</h2>
                        <ul>
                            <li class="s265-recipe-draw"><b><?php echo round(100 * $n['draw'] / $n['done']); ?>%</b> lớp bọt: trận hoà</li>
                            <li class="s265-recipe-away"><b><?php echo round(100 * $n['away'] / $n['done']); ?>%</b> lớp sữa: khách thắng</li>
                            <li class="s265-recipe-home"><b><?php echo round(100 * $n['home'] / $n['done']); ?>%</b> cà phê: chủ nhà thắng</li>
                        </ul>
                        <p>Pha từ <?php echo (int) $n['done']; ?> trận đã đá. <a href="<?php echo esc_url(s265_url('stats')); ?>">Thống kê từng đội</a></p>
                    </div>
                </section>
            <?php endif; ?>
            <?php if ($scorers['items']) : ?>
                <section class="s265-regulars">
                    <h2>Vua phá lưới</h2>
                    <ol>
                        <?php foreach (array_slice($scorers['items'], 0, 7) as $p) : ?>
                            <li><span><?php echo esc_html($p['name']); ?> <small><?php echo esc_html($p['club']['name']); ?></small></span><span class="s265-dots"></span><b><?php echo (int) $p['goals']; ?> bàn</b></li>
                        <?php endforeach; ?>
                    </ol>
                    <p><?php echo $scorers['late'] ? 'Nguồn mới chốt số bàn sau ' . (int) $scorers['apps'] . ' trận. ' : ''; ?><a href="<?php echo esc_url(s265_url('scorers')); ?>">Danh sách vua phá lưới</a></p>
                </section>
            <?php endif; ?>
        </div>
    </div>
    <?php if ($clips['items']) : ?>
        <section class="s265-plank-tv">
            <h2>Ti vi trong quán</h2>
            <div class="s265-video-grid"><?php echo implode('', array_map('s265_video_card', $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s265_posts_zone('Viết trên khăn giấy', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s265-prose s265-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

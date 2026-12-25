<?php
defined('ABSPATH') || exit;

$season = s120_fb_league(61);
$rounds = s120_fb_rounds($season['items']);
$now = $rounds ? s120_fb_round_now($rounds) : '';
$here = $rounds[$now] ?? array();
$names = array_map('strval', array_keys($rounds));
$at = array_search($now, $names, true);
$prev = $at ? $names[$at - 1] : '';
$table = s120_fb_table(61);
$scorers = s120_fb_scorers(61);
$live = (bool) array_filter($here, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS);
?>
<div class="s120-hall">
    <header class="s120-hall-head">
        <h1>Lịch thi đấu Ligue 1</h1>
        <p><?php echo $now !== '' ? esc_html($now . ', mùa ' . s120_fb_season_name(61, $season['season'])) . '. Áp phích chia theo ngày ở Paris, giờ ghi là giờ Việt Nam.' : 'Nguồn chưa có lịch mùa này.'; ?></p>
    </header>
    <?php echo $here ? s120_live('panels', s120_state($season, '') . s120_panels($here), $live) : s120_none($season, 'Áp phích Ligue 1 sẽ treo lại khi có lịch mới.'); ?>
</div>
<section class="s120-linebit">
    <h2>Đổi sang vòng khác</h2>
    <?php echo s120_fans($rounds, $now); ?>
</section>
<div class="s120-quay">
    <section>
        <h2>Bảng xếp hạng</h2>
        <?php echo $table['items'] ? s120_rank_table($table['items'][0], 61, 0, false) . s120_rank_keys($table['items'][0]) : s120_state($table, 'Mùa này chưa xếp hạng.'); ?>
        <a class="s120-section-link" href="<?php echo esc_url(s120_url('standings', array(61, ''))); ?>">Bảng có phong độ năm trận<?php echo s120_icon('go', 16); ?></a>
    </section>
    <div>
        <?php if ($prev !== '') : ?>
            <section>
                <h2>Tỷ số <?php echo esc_html(mb_strtolower($prev)); ?></h2>
                <ul class="s120-past">
                    <?php foreach ($rounds[$prev] as $e) : ?>
                        <li><span><?php echo esc_html($e['home']['name']); ?></span><b><?php echo esc_html($e['state'] === 'ns' ? s120_time('d/m', $e['ts']) : (s120_event_score($e) === '–' ? 'chờ' : s120_event_score($e))); ?></b><span><?php echo esc_html($e['away']['name']); ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <a class="s120-section-link" href="<?php echo esc_url(s120_bill_url($prev)); ?>">Mở tấm <?php echo esc_html(mb_strtolower($prev)); ?><?php echo s120_icon('go', 16); ?></a>
            </section>
        <?php endif; ?>
        <?php if ($scorers['items']) : ?>
            <section>
                <h2>Ghi bàn nhiều</h2>
                <ol class="s120-petals">
                    <?php foreach (array_slice($scorers['items'], 0, 4) as $p) : ?>
                        <li><b><?php echo (int) $p['goals']; ?></b><span><?php echo esc_html($p['name']); ?><small><?php echo esc_html($p['club']['name']); ?></small></span></li>
                    <?php endforeach; ?>
                </ol>
                <?php echo s120_fb_late($scorers); ?>
            </section>
        <?php endif; ?>
    </div>
</div>
<?php if ($reads = s120_posts(8)) : ?>
    <section class="s120-garden">
        <h2>Đọc trong lúc chờ tàu</h2>
        <?php echo s120_post_grid($reads); ?>
        <a class="s120-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết<?php echo s120_icon('go', 16); ?></a>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s120-prose s120-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

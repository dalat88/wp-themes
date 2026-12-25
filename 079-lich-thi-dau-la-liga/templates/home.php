<?php
defined('ABSPATH') || exit;

$season = s117_fb_league(140);
$rounds = s117_fb_rounds($season['items']);
$now = $rounds ? s117_fb_round_now($rounds) : '';
$here = $rounds[$now] ?? array();
$names = array_map('strval', array_keys($rounds));
$at = array_search($now, $names, true);
$after = $at === false ? '' : ($names[$at + 1] ?? '');
$table = s117_fb_table(140);
$scorers = s117_fb_scorers(140);
$sun = count(array_filter($here, fn ($e) => s117_sun_up($e['ts'])));
$live = (bool) array_filter($here, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS);
$lead = '<header class="s117-wall-head"><h1>Lịch thi đấu <span>La Liga</span></h1><p>' . esc_html($here ? $now . ', mùa ' . s117_fb_season_name(140, $season['season']) . ': ' . $sun . ' trận đá khi còn nắng, ' . (count($here) - $sun) . ' trận đá dưới đèn.' : 'Nguồn chưa có lịch mùa này.') . '</p><ul><li class="s117-key-sun">Trước khi mặt trời lặn ở Madrid</li><li class="s117-key-lamp">Sau khi mặt trời lặn</li></ul></header>';
?>
<?php echo s117_live('wall', s117_wall($here, $lead), $live); ?>
<?php echo $here ? '' : '<div class="s117-container">' . s117_state($season, 'Lịch La Liga mùa mới sẽ lên tường khi nguồn có dữ liệu.') . '</div>'; ?>
<div class="s117-patio">
    <section class="s117-patio-doors">
        <h2>Vòng số mấy?</h2>
        <p>Mỗi vòng là một số nhà. Số đang sáng là vòng trên bức tường phía trên.</p>
        <?php echo s117_doors($rounds, $now); ?>
        <?php if ($after !== '') : ?>
            <h3><a href="<?php echo esc_url(s117_door_url($after)); ?>"><?php echo esc_html($after); ?> có gì<?php echo s117_icon('go', 18); ?></a></h3>
            <ul class="s117-nextdoor">
                <?php foreach ($rounds[$after] as $e) : ?>
                    <li><time><?php echo esc_html(s117_time('d/m H:i', $e['ts'])); ?></time> <?php echo esc_html($e['home']['name'] . ' – ' . $e['away']['name']); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
    <section class="s117-patio-table">
        <h2>Ai đang ở trên cao</h2>
        <?php echo $table['items'] ? '<div class="s117-rank-box">' . s117_rank_table($table['items'][0], 140, 12, false) . '</div>' : s117_state($table, 'Mùa này chưa có bảng điểm.'); ?>
        <p class="s117-patio-more"><a class="s117-button" href="<?php echo esc_url(s117_url('standings', array(140, ''))); ?>">Đủ hai mươi đội</a> <?php if ($scorers['items']) : ?><a class="s117-section-link" href="<?php echo esc_url(s117_url('scorers', array(140, ''))); ?>">Ghi nhiều bàn nhất<?php echo $scorers['late'] ? ' sau ' . (int) $scorers['apps'] . ' trận' : ''; ?>: <?php echo esc_html($scorers['items'][0]['name']); ?><?php echo s117_icon('go', 16); ?></a><?php endif; ?></p>
    </section>
</div>
<?php if ($reads = s117_posts(8)) : ?>
    <section class="s117-arcade">
        <header><h2>Dạo dưới hàng hiên</h2><a class="s117-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài đọc<?php echo s117_icon('go', 16); ?></a></header>
        <?php echo s117_post_grid($reads); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s117-prose s117-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

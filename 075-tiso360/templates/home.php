<?php
defined('ABSPATH') || exit;

$day = s204_fb_day(s204_day());
$n = s204_event_counts($day['items']);
$groups = s204_event_groups($day['items']);
$bowl = array_slice($groups, 0, 8);
$rest = array_slice($groups, 8, 9);
$top = array_flip(S204_SITE['top_leagues']);
$pick = array_filter($day['items'], fn ($e) => in_array($e['state'], array('live', 'ft', 'ns'), true));
usort($pick, fn ($a, $b) => array(isset($top[$a['league']['id']]) || $a['hot'] >= 60 ? 0 : 1, array('live' => 0, 'ft' => 1, 'ns' => 2)[$a['state']], -$a['hot']) <=> array(isset($top[$b['league']['id']]) || $b['hot'] >= 60 ? 0 : 1, array('live' => 0, 'ft' => 1, 'ns' => 2)[$b['state']], -$b['hot']));
$table = s204_fb_table(S204_SITE['top_leagues'][0]);
$goals = s204_fb_scorers(S204_SITE['top_leagues'][0]);
$clips = s204_clip_list('highlights?', 4);
?>
<div class="s204-brow">
    <div class="s204-container s204-brow-in">
        <h1>Tỷ số bóng đá hôm nay</h1>
        <p><b><?php echo $n['live']; ?></b> đang đá <b><?php echo $n['ft']; ?></b> đã xong <b><?php echo $n['ns']; ?></b> sắp đá</p>
    </div>
</div>
<?php
ob_start();
if ($bowl) {
    echo '<div class="s204-bowl s204-bowl-' . count($bowl) . '">';
    foreach ($bowl as $i => $group) {
        echo s204_stand($group, in_array($i, array(1, 5), true) ? 5 : 4);
    }
    echo '<div class="s204-grass">' . ($pick ? s204_pitch_card($pick[0]) : '') . '</div></div>';
} else {
    echo '<div class="s204-container">' . s204_state($day, 'Nguồn chưa xếp trận nào cho hôm nay.') . '</div>';
}
echo '<div class="s204-container">' . s204_stamp($day) . '</div>';
echo s204_live('san', (string) ob_get_clean(), true, s204_day());
?>
<div class="s204-container s204-outer">
    <?php if ($rest) : ?>
        <section class="s204-outer-rest">
            <header class="s204-section-head">
                <h2 class="s204-section-title">Khán đài ngoài</h2>
                <a class="s204-section-link" href="<?php echo esc_url(s204_url('fixtures')); ?>">Đủ <?php echo $n['all']; ?> trận<?php echo s204_icon('go', 16); ?></a>
            </header>
            <div class="s204-outer-stands"><?php echo implode('', array_map(fn ($g) => s204_stand($g, 3), $rest)); ?></div>
        </section>
    <?php endif; ?>
    <div class="s204-outer-two">
        <?php
        echo s204_section('Bảng điểm ' . $table['league']['name'], $table['items'] ? s204_rank_table($table['items'][0], 0, 8, false) : s204_state($table, 'Giải chưa có bảng điểm.'), s204_url('standings'), 'Giải khác');
        echo s204_section('Ai ghi nhiều bàn', $goals['items'] ? s204_scorer_table($goals['items'], 7) . s204_fb_late($goals) : s204_state($goals, 'Nguồn chưa có danh sách ghi bàn.'), s204_url('scorers'), 'Cả danh sách');
        ?>
    </div>
    <?php
    echo $clips['items'] ? s204_section('Màn hình lớn', s204_video_grid($clips)) : '';
    echo s204_posts_zone('Bảng tin cổng vào', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s204-prose s204-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

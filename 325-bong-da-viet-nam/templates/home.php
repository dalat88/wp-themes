<?php
defined('ABSPATH') || exit;

$main = (int) S146_SITE['top_leagues'][0];
$table = s146_fb_table($main);
$season = s146_fb_league($main);
$rounds = s146_fb_rounds($season['items']);
$names = array_map('strval', array_keys($rounds));
$now = s146_fb_round_now($rounds);
$at = (int) array_search($now, $names, true);
$this_round = $rounds[$now] ?? array();
$last_round = $at > 0 ? $rounds[$names[$at - 1]] : array();
usort($this_round, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$wait = array_values(array_filter($season['items'], fn ($e) => in_array($e['state'], array('live', 'ns'), true)));
usort($wait, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$wait = array_slice($wait, 0, 3);
$rest = array_udiff($this_round, $wait, fn ($a, $b) => $a['id'] <=> $b['id']);
$rank = $table['items'] ? $table['items'][0]['rows'] : array();
$second = s146_fb_table(637);
$clips = s146_videos('live', 4, 'V.?League|Việt Nam|VFF|VPF|HCM|Hà Nội|Nam Định|Hải Phòng|Thanh Hoá|Đà Nẵng|Hà Tĩnh|Nghệ An|Ninh Bình|Thể Công|CAHN|HAGL|xứ Thanh|Lạch Tray|Hàng Đẫy');
$teams = s146_fb_teams($main);
?>
<section class="s146-green">
    <div class="s146-container">
        <div class="s146-green-say">
            <h1>Bóng đá Việt Nam</h1>
            <p><?php echo esc_html($rank ? 'Mặt trống là bảng điểm ' . $table['league']['name'] . ' sau ' . max(array_map(fn ($r) => (int) $r['pl'], $rank)) . ' vòng. Mỗi cánh sao là một đội, cánh càng dài thì điểm càng nhiều.' : 'Lịch, tỷ số và chuyện nghề của bóng đá trong nước.'); ?></p>
            <?php
            echo $wait ? '<h2>Sắp vào sân</h2>' . implode('', array_map('s146_ui_event', $wait)) : s146_none($season, 'Giải chưa xếp trận tiếp theo.');
            ?>
        </div>
        <?php echo $rank ? s146_drum($rank, $table['league']['name']) : s146_none($table, 'Giải chưa có thứ hạng.'); ?>
    </div>
</section>
<div class="s146-container s146-village s146-village-play">
    <?php
    $grid = fn (array $set) => '<div class="s146-cell">' . implode('', array_map('s146_ui_event', $set)) . '</div>';
    echo $rest ? s146_live('round', s146_section($table['league']['name'] . ', các trận còn lại ' . mb_strtolower($now), $grid($rest), s146_url('fixtures'), 'Lịch các giải')) : '';
    echo $last_round ? s146_section('Vừa đá xong, ' . mb_strtolower($names[$at - 1]), $grid($last_round), s146_url('results'), 'Mọi tỷ số') : '';
    ?>
</div>
<?php if (s146_posts(1)) : ?>
    <section class="s146-hall">
        <?php echo s146_palm(); ?>
        <div class="s146-container">
            <header class="s146-beam">
                <h2>Chuyện bóng đá nhà</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Vào góc đọc</a>
            </header>
            <div class="s146-couplets">
                <?php foreach (s146_post_cats() as $c) : ?>
                    <div class="s146-couplet">
                        <h3><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a></h3>
                        <ul>
                            <?php foreach (s146_posts(3, $c['slug']) as $p) : ?>
                                <li><a href="<?php echo esc_url($p['url']); ?>"><?php echo esc_html($p['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<div class="s146-container s146-village s146-village-two">
    <?php
    echo s146_section('Phong độ ' . $table['league']['name'], $teams['items'] ? s146_form_table($teams['items'], 8) : s146_state($teams, 'Chưa đủ trận để tính.'), s146_url('form'), 'Đủ các đội');
    echo s146_section($second['league']['name'], $second['items'] ? s146_rank_table($second['items'][0], 637, 8, false) : s146_state($second, 'Giải chưa có thứ hạng.'), s146_url('standings', array(637, $second['league']['name'])), 'Cả bảng');
    ?>
</div>
<?php if ($clips['items']) : ?>
    <div class="s146-container s146-village">
        <?php echo s146_section('Loa phường', '<div class="s146-video-grid">' . implode('', array_map('s146_video_card', $clips['items'])) . '</div>', s146_url('video'), 'Thêm video'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s146-prose s146-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

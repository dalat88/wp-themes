<?php
defined('ABSPATH') || exit;

$day = s141_fb_day(s141_day());
$late = s141_fb_day(s141_day(-1));
$done = array_merge(s141_event_pick($day['items'], 'ft'), s141_event_pick($late['items'], 'ft'));
usort($done, fn ($a, $b) => $b['ts'] <=> $a['ts']);
$posts = s141_posts(15);
$notes = $posts ? array() : s141_desk_notes($done, 11);
$told = array_column($notes, 'id');
$done = array_filter($done, fn ($e) => !in_array($e['id'], $told, true));
$done = array_slice(s141_wire_sort(array_slice($done, 0, 70)), 0, 7);
usort($done, fn ($a, $b) => $b['ts'] <=> $a['ts']);
$live = array_slice(s141_wire_sort(s141_fb_live()['items']), 0, 6);
$next = s141_fb_hot(6, array_map('intval', S141_SITE['top_leagues']));
$clips = s141_videos('live', 5);
$n = s141_event_counts($day['items']);
$news = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s141-date">
    <div class="s141-outer">
        <div class="s141-date-say">
            <h1>Tin bóng đá 24h</h1>
            <p><?php echo esc_html($n['all'] . ' trận trong ngày, ' . $n['ft'] . ' trận đã xong. Bấm một giờ để xem giờ đó có gì.'); ?></p>
        </div>
        <?php echo $day['items'] ? s141_clock_bar($day['items']) : s141_state($day, 'Bàn biên tập chưa nhận được trận nào cho hôm nay.'); ?>
    </div>
</section>
<div class="s141-outer s141-three">
    <section class="s141-vertical s141-vertical-read">
        <?php if ($posts || !$notes) : ?>
            <h2 class="s141-vertical-name"><a href="<?php echo esc_url($news); ?>">Bàn biên tập</a></h2>
            <?php echo $posts ? '<div class="s141-read">' . implode('', array_map('s141_ui_post', $posts)) . '</div>' : '<p class="s141-vertical-day">Bài mới của bàn biên tập sẽ hiện tại đây.</p>'; ?>
        <?php else : ?>
            <h2 class="s141-vertical-name"><a href="<?php echo esc_url(s141_url('results')); ?>">Kết quả đáng chú ý</a></h2>
            <div class="s141-read"><?php echo implode('', array_map('s141_ui_post', $notes)); ?></div>
        <?php endif; ?>
    </section>
    <section class="s141-vertical s141-vertical-wire">
        <h2 class="s141-vertical-name"><a href="<?php echo esc_url(s141_url('results')); ?>">Dây tin trận đấu</a></h2>
        <?php
        $wire = $live ? '<h3 class="s141-vertical-cut s141-vertical-hot">Bóng đang lăn</h3>' . implode('', array_map('s141_ui_event', $live)) : '';
        $wire .= '<h3 class="s141-vertical-cut">Vừa chốt tỷ số</h3>' . ($done ? implode('', array_map('s141_ui_event', $done)) : s141_none($late, 'Chưa có trận nào chốt tỷ số từ hôm qua tới giờ.'));
        echo s141_live('wire', $wire);
        ?>
        <h3 class="s141-vertical-cut">Sắp tới ở giải lớn</h3>
        <?php
        foreach (s141_event_days($next['items']) as $date => $set) {
            echo '<p class="s141-vertical-day">' . esc_html(s141_day_label($date)) . '</p>' . implode('', array_map('s141_ui_event', $set));
        }
        echo $next['items'] ? '' : s141_state($next, 'Các giải lớn chưa có trận trong lịch gần.');
        ?>
        <a class="s141-further" href="<?php echo esc_url(s141_url('fixtures')); ?>">Lịch cả ngày<?php echo s141_icon('go', 16); ?></a>
    </section>
    <section class="s141-vertical s141-vertical-clip">
        <h2 class="s141-vertical-name"><a href="<?php echo esc_url(s141_url('video')); ?>">Tin hình</a></h2>
        <?php echo $clips['items'] ? '<ul class="s141-clips">' . implode('', array_map('s141_clip', $clips['items'])) . '</ul>' : s141_state($clips, 'Kênh chưa đăng video mới.'); ?>
    </section>
</div>
<section class="s141-ranks">
    <div class="s141-outer">
        <h2 class="s141-vertical-name"><a href="<?php echo esc_url(s141_url('standings')); ?>">Năm đội đầu bảng</a></h2>
        <div class="s141-ranks-row">
            <?php
            foreach (array_slice(S141_SITE['top_leagues'], 0, 5) as $id) {
                $table = $id === 2 ? array('items' => array()) : s141_fb_table($id);
                if ($table['items']) {
                    echo '<div class="s141-ranks-one"><h3><a href="' . esc_url(s141_url('standings', array($id, $table['league']['name']))) . '">' . esc_html($table['league']['name']) . '</a></h3><ol>';
                    foreach (array_slice($table['items'][0]['rows'], 0, 5) as $r) {
                        echo '<li>' . s141_who($r['team'], 20) . '<b>' . (int) $r['pts'] . '</b></li>';
                    }
                    echo '</ol></div>';
                }
            }
            ?>
        </div>
    </div>
</section>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s141-prose s141-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

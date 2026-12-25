<?php
defined('ABSPATH') || exit;

s258_warm(4);
$stories = s258_stories_fresh(60, S258_WIRE_LEAGUES);
$tales = $stories['items'];
$lead = array_shift($tales);
$lanes = array_fill_keys(array('London', 'Madrid', 'Riyadh', 'New York', 'Tokyo', 'Hà Nội'), array());
foreach ($tales as $s) {
    $city = s258_city_of($s['event']['league']);
    if ($city !== '' && count($lanes[$city]) < 4) {
        $lanes[$city][] = $s;
    }
}
$hot = s258_fb_hot(40, S258_WIRE_LEAGUES);
$next = array_slice(s258_event_pick($hot['items'], 'ns'), 0, 8);
$clips = s258_clip_list('highlights?|thế giới ngoại hạng|quốc tế|champions|world cup', 4);
?>
<section class="s258-wall">
    <div class="s258-wall-in">
        <div class="s258-wall-head">
            <h1>Bóng đá quốc tế</h1>
            <p>Sáu thành phố, sáu chiếc đồng hồ. Tin bên dưới xếp theo nơi trận đấu diễn ra.</p>
        </div>
        <ul class="s258-clocks">
            <?php foreach (S258_CITIES as $city => $zone) : ?>
                <li data-clock="<?php echo esc_attr($zone); ?>"<?php echo s258_dark_in($zone) ? ' data-dark' : ''; ?>>
                    <?php echo s258_clock($zone); ?>
                    <b><?php echo esc_html($city); ?></b>
                    <time data-now><?php echo esc_html(s258_time_in($zone, 'H:i', time())); ?></time>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if ($lead) : ?>
            <?php $e = $lead['event']; ?>
            <div class="s258-preface">
                <div>
                    <p><?php echo esc_html($lead['kind'] . ', ' . $e['league']['name']); ?></p>
                    <h2><?php echo $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($lead['title']) . '</a>' : esc_html($lead['title']); ?></h2>
                    <p><?php echo esc_html($lead['text']); ?></p>
                </div>
                <div class="s258-preface-score" aria-hidden="true"><?php echo s258_logo($e['home'], 84); ?><b><?php echo esc_html($e['home']['score'] . '–' . $e['away']['score']); ?></b><?php echo s258_logo($e['away'], 84); ?></div>
            </div>
            <div class="s258-preface-kick"><h3>Bóng lăn lúc</h3><?php echo s258_kicks($e['ts']); ?></div>
        <?php else : ?>
            <?php echo s258_none($stories, 'Mấy ngày qua chưa có trận quốc tế nào kết thúc.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php foreach (array_filter($lanes) as $city => $set) : ?>
    <?php $zone = S258_CITIES[$city]; ?>
    <section class="s258-lane" data-clock="<?php echo esc_attr($zone); ?>"<?php echo s258_dark_in($zone) ? ' data-dark' : ''; ?>>
        <div class="s258-lane-in">
            <header>
                <?php echo s258_clock($zone); ?>
                <div>
                    <h2><?php echo esc_html($city); ?></h2>
                    <p><time data-now><?php echo esc_html(s258_time_in($zone, 'H:i', time())); ?></time><?php echo esc_html(s258_gap_hours($zone)); ?></p>
                </div>
            </header>
            <div class="s258-lane-news"><?php echo implode('', array_map('s258_story', $set)); ?></div>
        </div>
    </section>
<?php endforeach; ?>
<div class="s258-after">
    <section>
        <header><h2>Sắp đá ở đâu đó</h2><a href="<?php echo esc_url(s258_url('pool-next')); ?>">Lịch quốc tế</a></header>
        <?php echo $next ? '<div class="s258-departs">' . implode('', array_map('s258_ui_event', $next)) . '</div>' : s258_state(s258_list(array(), $hot), 'Các giải đang theo dõi chưa có trận nào được xếp giờ.'); ?>
    </section>
    <?php echo s258_posts_zone('Sổ tay phóng viên xa nhà', 4); ?>
    <?php if ($clips['items']) : ?>
        <section class="s258-after-clips">
            <header><h2>Xem bù trận khuya</h2><a href="<?php echo esc_url(s258_url('highlights')); ?>">Kho highlight</a></header>
            <div class="s258-video-grid"><?php echo implode('', array_map(fn ($v) => s258_video_card(array('title' => s258_clip_title($v['title'])) + $v), $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s258-prose s258-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

s259_warm(4, 2);
$floors = array();
$lead = array();
$source = array('state' => 'empty', 'at' => 0);
foreach (range(0, 4) as $i) {
    $day = s259_day(-$i);
    $list = s259_stories($day, 5, S259_BLOCK);
    $source = $list['state'] === 'ok' || $i === 0 ? $list : $source;
    $set = $list['items'];
    if (!$lead && $set) {
        $lead = array_shift($set);
    }
    if ($set) {
        $floors[$day] = array_slice($set, 0, 4);
    }
}
$floors = array_slice($floors, 0, 4, true);
$hot = s259_fb_hot(40, S259_SITE['top_leagues']);
$talk = array_filter(array_map('s259_od_join', array_slice(s259_event_pick($hot['items'], 'ns'), 0, 12)), fn ($e) => $e['chance']);
$clips = s259_clip_list('highlights?|bản tin|thế giới ngoại hạng', 4);
?>
<div class="s259-block">
    <section class="s259-crest-floor">
        <div class="s259-crest-say">
            <h1>Góc bóng đá</h1>
            <p>Mỗi tầng là một ngày, mỗi ô cửa là một trận. Ô sáng đèn là chuyện của 24 giờ qua.</p>
            <a href="<?php echo esc_url(s259_url('tips')); ?>">Nghe hàng xóm nhận định</a>
        </div>
        <?php if ($lead) : ?>
            <div class="s259-suite">
                <div class="s259-suite-glass">
                    <p><?php echo esc_html($lead['kind'] . ', ' . $lead['event']['league']['name'] . ', ' . s259_time('d/m', $lead['event']['ts'])); ?></p>
                    <h2><?php echo $lead['event']['url'] !== '' ? '<a href="' . esc_url($lead['event']['url']) . '">' . esc_html($lead['title']) . '</a>' : esc_html($lead['title']); ?></h2>
                    <div class="s259-suite-score"><?php echo s259_logo($lead['event']['home'], 72); ?><b><?php echo esc_html($lead['event']['home']['score'] . '–' . $lead['event']['away']['score']); ?></b><?php echo s259_logo($lead['event']['away'], 72); ?><p><?php echo esc_html($lead['text']); ?></p></div>
                </div>
            </div>
        <?php else : ?>
            <?php echo s259_none($source, 'Năm ngày qua các giải lớn chưa có trận nào kết thúc, cả khu đang tắt đèn.'); ?>
        <?php endif; ?>
    </section>
    <?php foreach ($floors as $day => $set) : ?>
        <section class="s259-floor">
            <h2><a href="<?php echo esc_url(s259_url('stories', array($day))); ?>"><?php echo implode(' ', array_map(fn ($part) => '<span>' . esc_html($part) . '</span>', explode(', ', s259_day_label($day)))); ?></a></h2>
            <div class="s259-floor-row">
                <?php echo implode('', array_map('s259_story', $set)); ?>
                <?php echo str_repeat('<span class="s259-shut" aria-hidden="true"></span>', 4 - count($set)); ?>
            </div>
        </section>
    <?php endforeach; ?>
    <?php if ($talk) : ?>
        <section class="s259-ground">
            <header><h2>Quán nước dưới sảnh</h2><a href="<?php echo esc_url(s259_url('tips')); ?>">Đọc nhận định</a></header>
            <p>Phần trăm quy đổi từ giá thị trường đang có, không phải dự đoán của trang.</p>
            <div class="s259-tables">
                <?php foreach (array_slice($talk, 0, 6) as $e) : ?>
                    <div><?php echo s259_ui_event($e) . s259_chance($e['chance'], array($e['home']['name'], 'Hoà', $e['away']['name'])); ?></div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<div class="s259-yard">
    <?php echo s259_posts_zone('Giấy dán bảng tin khu nhà', 4); ?>
    <?php if ($clips['items']) : ?>
        <section class="s259-yard-clips">
            <header><h2>Nhà nào cũng mở tivi</h2><a href="<?php echo esc_url(s259_url('results')); ?>">Xem kết quả</a></header>
            <div class="s259-video-grid"><?php echo implode('', array_map(fn ($v) => s259_video_card(array('title' => s259_clip_title($v['title'])) + $v), $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s259-prose s259-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

$odds = array_map(fn ($n) => s239_fb_path('odds', s239_day($n)), array(-1, 2, 3));
S239_Feed::many(array_merge(array('football/hot.json', 'football/live.json', s239_fb_path('fixtures', s239_day(-1))), $odds));
$focus = s239_focus(3);
$known = array_map(fn ($m) => $m['event']['id'], $focus['items']);
$hot = s239_fb_hot(60, S239_SITE['top_leagues']);
$more = array_filter($hot['items'], fn ($e) => $e['state'] === 'ns' && !in_array($e['id'], $known, true));
usort($more, fn ($a, $b) => array(s239_time('Ymd', $a['ts']), -$a['hot']) <=> array(s239_time('Ymd', $b['ts']), -$b['hot']));
$scenes = array_merge($focus['items'], array_map(fn ($e) => array('event' => $e), array_slice($more, 0, 5)));
if (count($scenes) > 2) {
    [$scenes[0], $scenes[1]] = array($scenes[1], $scenes[0]);
}
$live = s239_fb_live();
$clips = s239_videos('playlists', 4, 'highlight|tóm tắt');
$past = s239_stories(s239_day(-1), 5);
?>
<section class="s239-theatre" data-stage>
    <div class="s239-drape" aria-hidden="true"></div>
    <h1>Trận cầu tâm điểm</h1>
    <?php if ($scenes) : ?>
        <div class="s239-scenes" data-scenes tabindex="0" role="region" aria-label="Các trận lớn, cuộn ngang để đổi trận">
            <?php
            foreach ($scenes as $i => $m) {
                echo s239_scene($m, $i + 1);
            }
            ?>
        </div>
        <div class="s239-cues">
            <button type="button" data-cue="-1" aria-label="Màn trước"><?php echo s239_icon('left', 24); ?></button>
            <p aria-live="polite">Màn <b data-scene-now>1</b> trên <?php echo count($scenes); ?></p>
            <button type="button" data-cue="1" aria-label="Màn sau"><?php echo s239_icon('right', 24); ?></button>
        </div>
    <?php else : ?>
        <div class="s239-casing"><?php echo s239_state($focus, 'Chưa có trận lớn nào trong chương trình tuần này.'); ?></div>
    <?php endif; ?>
</section>
<div class="s239-casing s239-after">
    <?php echo $live['items'] ? s239_live('dang-dien', s239_section('Đang diễn lúc này', '<div class="s239-assembly-list">' . implode('', array_map('s239_ui_event', array_slice($live['items'], 0, 6))) . '</div>', s239_url('centre'), 'Theo dõi diễn biến'), true) : ''; ?>
    <?php if ($past['items']) : ?>
        <section class="s239-reviews">
            <header>
                <h2>Đêm diễn hôm qua</h2>
                <p>Những trận có tình tiết đáng kể nhất ngày <?php echo esc_html(s239_time('d/m', s239_day_ts(s239_day(-1)))); ?>, chọn theo tỷ số và mức giá trước trận.</p>
            </header>
            <ol><?php echo implode('', array_map('s239_review', $past['items'])); ?></ol>
        </section>
    <?php endif; ?>
    <?php echo $clips['items'] ? s239_section('Xem lại vài cảnh hay', s239_video_grid($clips), s239_url('highlights'), 'Tất cả video') : ''; ?>
    <?php echo s239_posts_zone('Tờ chương trình', 3); ?>
    <?php echo s239_od_note(); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s239-prose s239-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

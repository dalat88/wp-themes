<?php
defined('ABSPATH') || exit;

s257_warm(3, array(39, 140, 340));
$stories = s257_stories_fresh(12, S257_WIDE);
$tales = $stories['items'];
$lead = array_shift($tales);
$hot = s257_fb_hot(40, S257_SITE['top_leagues']);
$next = s257_event_pick($hot['items'], 'ns');
$clips = s257_clip_list('highlights?|bản tin|thế giới ngoại hạng', 6);
$cells = array_map('s257_story', array_slice($tales, 0, 9));
foreach (array_slice($clips['items'], 0, 2) as $i => $v) {
    array_splice($cells, 2 + 4 * $i, 0, array(s257_cell_clip($v)));
}
foreach (array_slice($next, 0, 13 - count($cells)) as $e) {
    $cells[] = s257_cell_next($e);
}
$tables = array_filter(array_map('s257_fb_table', array(39, 140, 340)), fn ($t) => $t['items']);
?>
<section class="s257-comb">
    <div class="s257-comb-core">
        <h1>Tin thể thao</h1>
        <?php if ($lead) : ?>
            <div class="s257-comb-score" aria-hidden="true"><?php echo s257_logo($lead['event']['home'], 64); ?><b><?php echo esc_html($lead['event']['home']['score'] . '–' . $lead['event']['away']['score']); ?></b><?php echo s257_logo($lead['event']['away'], 64); ?></div>
            <h2><?php echo $lead['event']['url'] !== '' ? '<a href="' . esc_url($lead['event']['url']) . '">' . esc_html($lead['title']) . '</a>' : esc_html($lead['title']); ?></h2>
            <p><?php echo esc_html($lead['text']); ?></p>
        <?php else : ?>
            <h2>Lưới đang chờ trận mới</h2>
            <p><?php echo esc_html($stories['state'] === 'empty' || $stories['state'] === 'ok' ? 'Ba ngày qua các giải lớn chưa có trận nào kết thúc.' : 'Nguồn tỷ số chưa trả lời. Trang sẽ tự đọc lại.'); ?></p>
        <?php endif; ?>
    </div>
    <?php echo implode('', $cells); ?>
</section>
<div class="s257-round">
    <section class="s257-round-next">
        <header><h2>Sắp lăn bóng</h2><a href="<?php echo esc_url(s257_url('fixtures')); ?>">Lịch theo ngày</a></header>
        <?php echo $next ? '<div class="s257-bars">' . implode('', array_map('s257_ui_event', array_slice($next, 0, 10))) . '</div>' : s257_state(s257_list(array(), $hot), 'Các giải lớn chưa có trận nào được xếp giờ.'); ?>
    </section>
    <?php if ($tables) : ?>
        <section>
            <header><h2>Ba bảng đáng ngó</h2><a href="<?php echo esc_url(s257_url('standings')); ?>">Mọi bảng hạng</a></header>
            <div class="s257-trio">
                <?php foreach ($tables as $t) : ?>
                    <div>
                        <h3><a href="<?php echo esc_url(s257_url('standings', array($t['league']['id'], $t['league']['name']))); ?>"><?php echo esc_html($t['league']['name']); ?></a></h3>
                        <ol>
                            <?php foreach (array_slice($t['items'][0]['rows'], 0, 5) as $r) : ?>
                                <li><b><?php echo (int) $r['rk']; ?></b><?php echo s257_who($r['team'], 26); ?><span><?php echo (int) $r['pts']; ?> điểm</span></li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
    <?php echo s257_posts_zone('Viết dài hơn một ô', 4); ?>
    <?php if (count($clips['items']) > 2) : ?>
        <section class="s257-round-clips">
            <header><h2>Xem một vòng</h2><a href="<?php echo esc_url(s257_url('video')); ?>">Kho video</a></header>
            <div class="s257-video-grid"><?php echo implode('', array_map(fn ($v) => s257_video_card(array('title' => s257_clip_title($v['title'])) + $v), array_slice($clips['items'], 2, 4))); ?></div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s257-prose s257-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

<?php
defined('ABSPATH') || exit;

s251_warm(4, array(39));
$fresh = s251_stories_fresh(22, S251_PAPER);
$tales = $fresh['items'];
$lead = array_shift($tales);
$left = array_splice($tales, 0, 4);
$mid = array_splice($tales, 0, 4);
$thin = array_splice($tales, 0, 4);
$brief = array_slice($tales, 0, 8);
$clips = s251_clip_list('highlights?|bản tin|thế giới ngoại hạng', 5);
$next = s251_fb_hot(40, S251_SITE['top_leagues']);
$next['items'] = array_slice(s251_event_pick($next['items'], 'ns'), 0, 16);
$table = s251_fb_table(39);
$size = $lead ? (mb_strlen($lead['title']) > 52 ? 'long' : (mb_strlen($lead['title']) > 34 ? 'mid' : 'short')) : 'short';
?>
<div class="s251-sheet">
    <section class="s251-splash s251-splash-<?php echo esc_attr($size); ?>">
        <h1><span>Tin bóng đá <?php echo esc_html(s251_small_first(s251_weekday(s251_day())) . ' ' . s251_time('d/m')); ?></span> <?php echo $lead ? s251_tale_link($lead) : 'Tin bóng đá từ kết quả các trận vừa xong'; ?></h1>
        <?php if ($lead) : ?>
            <div class="s251-splash-under">
                <?php echo s251_tale_plate($lead['event']); ?>
                <div>
                    <p class="s251-splash-text"><?php echo esc_html($lead['text']); ?></p>
                    <p class="s251-splash-when">Trận bắt đầu lúc <?php echo esc_html(s251_time('H:i', $lead['event']['ts']) . ' ngày ' . s251_time('d/m', $lead['event']['ts'])); ?>. <?php echo esc_html($lead['event']['home']['name'] . ' đá sân nhà.'); ?></p>
                </div>
                <?php if ($lead['event']['url'] !== '') : ?>
                    <a class="s251-splash-go" href="<?php echo esc_url($lead['event']['url']); ?>">Diễn biến, đội hình, số liệu<?php echo s251_icon('go', 20); ?></a>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <?php echo s251_none($fresh, 'Mấy ngày qua các giải lớn chưa có trận nào kết thúc.'); ?>
        <?php endif; ?>
    </section>
    <?php if ($left) : ?>
        <div class="s251-six">
            <div class="s251-six-a"><?php echo implode('', array_map(fn ($s, $i) => s251_tale($s, $i === 0), $left, array_keys($left))); ?></div>
            <div class="s251-six-b"><?php echo implode('', array_map(fn ($s, $i) => s251_tale($s, $i === 2), $mid, array_keys($mid))); ?></div>
            <div class="s251-six-c"><?php echo implode('', array_map('s251_tale', $thin)); ?></div>
            <aside class="s251-six-d">
                <h2>Tin vắn</h2>
                <?php if ($brief) : ?>
                    <ul><?php echo implode('', array_map('s251_tale_brief', $brief)); ?></ul>
                <?php else : ?>
                    <p>Những trận đáng ghi trong tuần đã nằm ở các cột bên.</p>
                <?php endif; ?>
                <a href="<?php echo esc_url(s251_url('stories')); ?>">Mọi tin theo ngày</a>
            </aside>
        </div>
    <?php endif; ?>
    <?php echo s251_posts_zone('Bài của ban biên tập', 4); ?>
    <?php if ($clips['items']) : ?>
        <section class="s251-carousel">
            <header><h2>Trang hình</h2><a href="<?php echo esc_url(s251_url('video')); ?>">Toàn bộ video</a></header>
            <div class="s251-carousel-row"><?php echo implode('', array_map(fn ($v) => s251_video_card(array('title' => s251_clip_title($v['title'])) + $v), $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
    <div class="s251-back">
        <section class="s251-back-next">
            <header><h2>Sắp đá</h2><a href="<?php echo esc_url(s251_url('fixtures')); ?>">Lịch từng ngày</a></header>
            <?php echo $next['items'] ? '<div class="s251-back-list">' . implode('', array_map('s251_ui_event', $next['items'])) . '</div>' : s251_state($next, 'Các giải lớn chưa có trận nào trong mấy ngày tới.'); ?>
        </section>
        <section class="s251-back-rank">
            <header><h2>Bảng điểm <?php echo esc_html($table['league']['name']); ?></h2><a href="<?php echo esc_url(s251_url('standings')); ?>">Các giải khác</a></header>
            <?php echo $table['items'] ? s251_rank_table($table['items'][0], 39, 10, false) : s251_state($table, 'Nguồn chưa có bảng điểm mùa này.'); ?>
        </section>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s251-prose s251-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

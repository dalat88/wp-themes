<?php
defined('ABSPATH') || exit;

$own = array(340, 341, 637);
S294_Feed::many(array_merge(array('football/standings/637.json', 'football/video/playlists.json', 'football/video/news.json', 'football/video/live.json', 'football/leagues/340/' . s294_fb_season(340) . '.json', 'football/leagues/637/' . s294_fb_season(637) . '.json'), array_map(fn ($i) => s294_fb_path('fixtures', s294_day($i)), array(-1, -2, -3, -4))));
$table = s294_fb_table(340);
$rows = $table['items'][0]['rows'] ?? array();
$season = s294_fb_league(340);
$news = s294_stories_fresh(6, $own);
$lead = array_shift($news['items']);
$open = array_merge(s294_event_pick($season['items'], 'live'), s294_event_pick($season['items'], 'ns'));
$open = array_slice($open, 0, 7);
$last = array_slice(array_reverse(s294_event_pick($season['items'], 'ft')), 0, 7);
$clips = s294_clip_list('v-?league|hạng nhất|cúp quốc gia|việt nam|vietnam', 4);
?>
<div class="s294-owner">
    <section class="s294-shout">
        <div class="s294-holder s294-shout-in">
            <?php echo s294_horn(); ?>
            <div class="s294-shout-text">
                <h1>Tin V-League <span>phát theo giờ bóng lăn</span></h1>
                <?php if ($lead) : ?>
                    <?php echo s294_story($lead, 's294-notice-big'); ?>
                <?php elseif ($open) : ?>
                    <p class="s294-shout-lull">Mấy ngày qua không có trận nào kết thúc. Trận kế tiếp: <?php echo esc_html($open[0]['home']['name'] . ' gặp ' . $open[0]['away']['name'] . ', ' . s294_time('H:i d/m', $open[0]['ts'])); ?>.</p>
                <?php else : ?>
                    <?php echo s294_none($season, 'Giải chưa có lịch của mùa này.'); ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <div class="s294-holder s294-owner-in">
        <?php if ($rows) : ?>
            <section>
                <header class="s294-owner-head">
                    <h2>Phố V-League</h2>
                    <p>Số nhà là thứ hạng, nhà càng cao càng nhiều điểm.</p>
                    <a href="<?php echo esc_url(s294_url('standings')); ?>">Bảng điểm đầy đủ</a>
                </header>
                <?php echo s294_street($rows); ?>
            </section>
        <?php endif; ?>
        <div class="s294-hours">
            <section>
                <header class="s294-owner-head">
                    <h2>Đã phát</h2>
                    <a href="<?php echo esc_url(s294_url('stories')); ?>">Mọi bản tin</a>
                </header>
                <?php if ($news['items']) : ?>
                    <?php echo implode('', array_map('s294_story', $news['items'])); ?>
                <?php elseif ($last) : ?>
                    <?php echo implode('', array_map('s294_ui_event', $last)); ?>
                <?php else : ?>
                    <?php echo s294_none($season, 'Chưa có trận nào kết thúc ở mùa này.'); ?>
                <?php endif; ?>
            </section>
            <section>
                <header class="s294-owner-head">
                    <h2>Sắp lên loa</h2>
                    <a href="<?php echo esc_url(s294_url('rounds')); ?>">Cả vòng đấu</a>
                </header>
                <?php echo s294_live('soon', $open ? implode('', array_map('s294_ui_event', $open)) : s294_none($season, 'Giải chưa xếp trận tiếp theo.'), true, s294_day()); ?>
            </section>
        </div>
        <?php if ($clips['items']) : ?>
            <section>
                <header class="s294-owner-head">
                    <h2>Xem lại bằng hình</h2>
                    <a href="<?php echo esc_url(s294_url('highlights')); ?>">Tất cả video</a>
                </header>
                <?php echo s294_video_grid($clips); ?>
            </section>
        <?php endif; ?>
        <?php echo s294_posts_zone('Bài viết mới', 4); ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s294-prose s294-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

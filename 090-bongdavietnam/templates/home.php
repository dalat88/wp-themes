<?php
defined('ABSPATH') || exit;

S291_Feed::many(array_merge(array('football/standings/637.json', 'football/leagues/7/2027.json', 'football/leagues/340/' . s291_fb_season(340) . '.json', 'football/video/playlists.json'), array_map(fn ($i) => s291_fb_path('fixtures', s291_day($i)), array(-1, -2, -3, -4)), array('football/video/news.json', 'football/video/live.json')));
$one = s291_fb_table(340);
$two = s291_fb_table(637);
$season = s291_fb_league(340);
$rows = $one['items'][0]['rows'] ?? array();
$layers = array_filter(array('mot' => $rows, 'hai' => $two['items'][0]['rows'] ?? array()));
$cup = s291_fb_league(7, 2027);
$flag = array_slice(array_values(array_filter($cup['items'], fn ($e) => in_array('Việt Nam', array($e['home']['name'], $e['away']['name']), true) && in_array($e['state'], array('ns', 'live'), true))), 0, 3);
$tales = s291_stories_fresh(7, array(340, 637, 341, 831));
$clips = s291_clip_list('v-?league|việt nam|viet nam|vietnam', 5);
?>
<div class="s291-holder s291-local">
    <div class="s291-trip">
        <div class="s291-trip-map">
            <h1><span>Bóng đá Việt Nam</span> <span>từ Bắc vào Nam</span></h1>
            <p>Mỗi đội nằm đúng thành phố của mình. Số trong vòng tròn là thứ hạng hiện tại.</p>
            <?php if (count($layers) > 1) : ?>
                <div class="s291-trip-pick" role="group" aria-label="Chọn hạng đấu trên bản đồ">
                    <button type="button" data-viet-pick="mot" aria-pressed="true">V-League 1</button>
                    <button type="button" data-viet-pick="hai" aria-pressed="false">Hạng Nhất</button>
                </div>
            <?php endif; ?>
            <?php echo s291_viet_map($layers); ?>
            <?php echo $layers ? '' : s291_none($one, 'Mùa mới chưa có bảng xếp hạng nên bản đồ chưa gắn tên đội.'); ?>
        </div>
        <div class="s291-trip-road">
            <?php echo s291_live('road', s291_state($season, $season['items'] ? '' : 'V-League chưa có lịch của mùa này.') . implode('', array_map(fn ($key) => s291_region($key, $rows, $season), array_keys(S291_VIET_PARTS))), true, s291_day()); ?>
            <p class="s291-clue">Trận xếp theo vùng của đội chủ nhà. Khoảng cách tính theo đường chim bay giữa hai thành phố.</p>
        </div>
    </div>
    <?php if ($flag) : ?>
        <section class="s291-flagline">
            <header>
                <h2>Đội tuyển ở <?php echo esc_html($cup['league']['name']); ?></h2>
                <p>Trận đầu còn <?php echo max(0, (int) ceil((s291_day_ts(s291_time('Y-m-d', $flag[0]['ts'])) - s291_day_ts(s291_day())) / DAY_IN_SECONDS)); ?> ngày</p>
            </header>
            <div class="s291-flagline-list"><?php echo implode('', array_map('s291_stone', $flag)); ?></div>
        </section>
    <?php endif; ?>
    <div class="s291-lower">
        <?php echo s291_section('Bảng xếp hạng V-League', $rows ? s291_rank_table($one['items'][0], 340, 0, true) : s291_none($one, 'Nguồn chưa có bảng điểm của mùa này.'), s291_url('standings'), 'Cả hạng Nhất'); ?>
        <section class="s291-tales">
            <h2>Vừa xong trên sân</h2>
            <?php if ($tales['items']) : ?>
                <ol>
                    <?php foreach ($tales['items'] as $s) : ?>
                        <li>
                            <time datetime="<?php echo esc_attr(s291_time('c', $s['event']['ts'])); ?>"><?php echo s291_time('d/m', $s['event']['ts']); ?></time>
                            <h3><a href="<?php echo esc_url($s['event']['url'] ?: s291_url('stories')); ?>"><?php echo esc_html($s['title']); ?></a></h3>
                            <p><?php echo esc_html($s['text']); ?></p>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php else : ?>
                <?php echo s291_state($tales, 'Năm ngày qua các giải trong nước không có trận nào kết thúc.'); ?>
            <?php endif; ?>
        </section>
    </div>
    <?php echo $clips['items'] ? s291_section('Video có đội Việt Nam', s291_video_grid($clips), s291_url('highlights')) : ''; ?>
    <?php echo s291_posts_zone('Sổ tay dọc đường', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s291-prose s291-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

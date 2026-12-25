<?php
defined('ABSPATH') || exit;

$season = s115_fb_league(39);
$rounds = s115_fb_rounds($season['items']);
$now = $rounds ? s115_fb_round_now($rounds) : '';
$here = $rounds[$now] ?? array();
$names = array_map('strval', array_keys($rounds));
$at = array_search($now, $names, true);
$next = $at === false ? array() : array_slice($names, $at + 1, 2);
$table = s115_fb_table(39);
$scorers = s115_fb_scorers(39);
$videos = s115_videos('all', 4, 'premier league|ngoại hạng|arsenal|liverpool|chelsea|manchester|tottenham|newcastle');
if (!$videos['items']) {
    $videos = s115_videos('live', 4, 'premier league|ngoại hạng|arsenal|liverpool|chelsea|manchester|tottenham|newcastle');
}
$live = (bool) array_filter($here, fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS);
?>
<div class="s115-trunk">
    <header class="s115-start">
        <h1>Lịch thi đấu Ngoại hạng Anh <span><?php echo esc_html(s115_fb_season_name(39, $season['season'])); ?></span></h1>
        <?php echo $rounds ? s115_tube($rounds, $now) : s115_none($season, 'Nguồn chưa có lịch của mùa giải này.'); ?>
    </header>
    <?php
    echo $here ? s115_station($now, s115_round_span($here) . ', giờ Việt Nam', s115_live('round', s115_state($season, '') . s115_round_days($here), $live), s115_round_url($now), 'Trang của vòng này', 's115-station-now') : '';
    $soon = '';
    foreach ($next as $name) {
        $rows = '';
        foreach ($rounds[$name] as $e) {
            $rows .= '<li><time>' . esc_html(s115_time('d/m H:i', $e['ts'])) . '</time><span>' . esc_html($e['home']['name'] . ' – ' . $e['away']['name']) . '</span></li>';
        }
        $soon .= '<section class="s115-soon"><h3><a href="' . esc_url(s115_round_url($name)) . '">' . esc_html($name) . s115_icon('go', 16) . '</a></h3><ul>' . $rows . '</ul></section>';
    }
    echo s115_station('Ga kế tiếp', 'Giờ của các vòng xa có thể còn đổi', $soon === '' ? '' : '<div class="s115-soons">' . $soon . '</div>', s115_view_link(s115_view_key('rounds', array('league' => 39))), 'Đủ 38 vòng');
    echo s115_station('Bảng xếp hạng', 'Mười đội dẫn đầu', $table['items'] ? s115_rank_table($table['items'][0], 39, 10) . s115_rank_keys($table['items'][0]) : s115_state($table, 'Mùa mới chưa có thứ hạng.'), s115_url('standings', array(39, '')), 'Đủ 20 đội', 's115-station-change');
    echo s115_station('Ghi bàn', 'Năm chân sút dẫn đầu', $scorers['items'] ? s115_fb_late($scorers) . s115_scorer_table($scorers['items'], 5) : '', s115_url('scorers', array(39, '')), 'Cả danh sách');
    echo s115_station('Video', 'Mới đăng trên kênh của chủ trang', $videos['items'] ? s115_video_grid($videos) : '', s115_url('video'), 'Xem thêm video');
    echo s115_station('Bài viết', 'Đọc để hiểu tờ lịch', s115_post_grid(s115_posts(8)), (string) get_permalink((int) get_option('page_for_posts')), 'Tất cả bài', 's115-station-last');
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s115-prose s115-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

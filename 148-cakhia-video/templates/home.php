<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$live = ckvd_live_matches();
$todayList = ckvd_matches_on($today);
add_action('wp_head', static function () {
    echo '<link rel="preconnect" href="https://i.ytimg.com">';
}, 2);
wp_enqueue_script(
    'ckvd-film',
    get_stylesheet_directory_uri() . '/assets/js/film.js',
    [],
    (string) filemtime(get_stylesheet_directory() . '/assets/js/film.js'),
    ['in_footer' => true, 'strategy' => 'defer']
);
get_header();
?>
<div class="ckvd-wrap ckvd-boardhome">
<div class="ckvd-nameplate">
<div><small><?php echo esc_html(ckvd_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckvd_date_label($today,true)); ?></small>
<h1>Phòng chiếu bóng đá</h1></div>
<button type="button" data-open-search class="ckvd-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php
$clips = array_column(array_merge(ckvd_yt_items('live.json'), ckvd_yt_items('news.json')), null, 'id');
usort($clips, static fn($a, $b) => $b['pub'] <=> $a['pub']);
?>
<section class="ckvd-film">
    <?php
    if (!$clips) {
        echo ckvd_groups_html([], 'Nguồn video chưa có nội dung.');
    }
    foreach (array_slice($clips, 0, 9) as $index => $clip) {
        $card = ckvd_video_card($clip);
        if (class_exists('WP_HTML_Tag_Processor')) {
            $tags = new WP_HTML_Tag_Processor($card);
            if ($tags->next_tag('IMG')) {
                if ($index === 0) {
                    $tags->set_attribute('loading', 'eager');
                    $tags->set_attribute('fetchpriority', 'high');
                    $tags->set_attribute('srcset', implode(', ', [
                        esc_url_raw($clip['thumb_sm']) . ' 320w',
                        esc_url_raw($clip['thumb_fb']) . ' 480w',
                        esc_url_raw($clip['thumb']) . ' 640w',
                        esc_url_raw($clip['thumb_hq']) . ' 1280w',
                    ]));
                    $tags->set_attribute('sizes', '(max-width: 850px) 94vw, 620px');
                } else {
                    $tags->set_attribute('sizes', '(max-width: 850px) 46vw, 300px');
                }
                $card = $tags->get_updated_html();
            }
        }
        if ($index > 0) {
            $card = preg_replace('~<img\b[^>]*>~i', '<template data-after-cover>$0</template><noscript>$0</noscript>', $card, 1);
        }
        echo $card;
    }
    ?>
</section>
<a class="ckvd-allgames" href="<?php echo esc_url(home_url('video/')); ?>">Xem thư viện video →</a>
<div class="ckvd-columns"><?php ckvd_fixture_list($live?:$todayList,$live?'Đang thi đấu':'Lịch hôm nay');get_template_part('parts/side-leagues'); ?></div>

</div>
<?php get_footer();

<?php
defined('ABSPATH') || exit;

$today = s201_fb_day(s201_day());
$done = s201_event_pick($today['items'], 'ft');
$day = s201_day();
$from = $today;
if (count($done) < 12) {
    $from = s201_fb_day(s201_day(-1));
    $late = s201_event_pick($from['items'], 'ft');
    if (count($late) > count($done)) {
        $done = $late;
        $day = s201_day(-1);
    }
}
$groups = array_slice(s201_event_groups($done), 0, 14);
$live = s201_fb_live();
$next = s201_fb_hot(40);
$next = array_slice(s201_event_pick($next['items'], 'ns'), 0, 8);
$table = s201_fb_table(S201_SITE['top_leagues'][0]);
$sum = s201_fb_totals($done);
$news = s201_stories_fresh(4);
$clips = s201_clip_list('highlights?', 4);
?>
<div class="s201-tablet">
    <aside class="s201-tablet-side" aria-label="Giải có kết quả">
        <div class="s201-tablet-stick">
            <p class="s201-tablet-side-top">Thực đơn<b><?php echo esc_html(s201_weekday($day)); ?></b></p>
            <?php echo s201_card_list($groups); ?>
            <a class="s201-tablet-all" href="<?php echo esc_url(s201_url('league')); ?>">Mọi giải đấu</a>
        </div>
    </aside>
    <div class="s201-tablet-main">
        <header class="s201-tablet-head">
            <h1>KQBD <?php echo esc_html(mb_strtolower(s201_day_label($day))); ?></h1>
            <p><?php echo $sum['done'] ? esc_html($sum['done'] . ' trận đã xong, ' . $sum['goals'] . ' bàn thắng. Cột phải là giờ bóng lăn theo giờ Việt Nam.') : 'Chưa có trận nào chốt tỷ số.'; ?></p>
        </header>
        <?php
        if ($live['items']) {
            echo s201_live('bep', '<section class="s201-stove"><h2>Đang trên bếp <small>' . count($live['items']) . ' trận đang đá</small></h2><div class="s201-stove-list">' . implode('', array_map('s201_ui_event', array_slice($live['items'], 0, 8))) . '</div><a class="s201-section-link" href="' . esc_url(s201_url('live')) . '">Mọi trận đang đá' . s201_icon('go', 16) . '</a></section>');
        }
        echo $groups ? '<div class="s201-tablet-cols">' . s201_card_groups($groups) . '</div>' : s201_none($from, 'Nguồn chưa chốt kết quả trận nào.');
        ?>
        <p class="s201-tablet-more"><a class="s201-button" href="<?php echo esc_url(s201_url('results')); ?>">Xem hết kết quả</a><a class="s201-button s201-button-plain" href="<?php echo esc_url(s201_view_link(s201_view_key('results'), s201_day(-1))); ?>">Kết quả hôm qua</a></p>
    </div>
</div>
<div class="s201-outer s201-after">
    <section class="s201-order">
        <h2>Món sắp ra</h2>
        <?php echo $next ? '<div class="s201-order-list">' . implode('', array_map(fn ($e) => s201_event_open($e, 's201-ticket-row') . '<time>' . s201_time('H:i', $e['ts']) . '<small>' . esc_html(s201_weekday(s201_time('Y-m-d', $e['ts']), true) . ' ' . s201_time('d/m', $e['ts'])) . '</small></time><span>' . s201_logo($e['home'], 22) . '<b>' . esc_html($e['home']['name']) . '</b></span><span>' . s201_logo($e['away'], 22) . '<b>' . esc_html($e['away']['name']) . '</b></span><em>' . esc_html($e['league']['name']) . '</em>' . s201_event_close($e), $next)) . '</div>' : '<p class="s201-guideline">Nguồn chưa xếp trận nào sắp tới.</p>'; ?>
        <a class="s201-section-link" href="<?php echo esc_url(s201_url('fixtures')); ?>">Lịch từng ngày<?php echo s201_icon('go', 16); ?></a>
    </section>
    <?php echo $news['items'] ? '<section class="s201-lounge"><h2>Chuyện bàn bên</h2>' . implode('', array_map('s201_story', $news['items'])) . '</section>' : ''; ?>
    <section class="s201-tab">
        <h2><?php echo esc_html($table['league']['name']); ?></h2>
        <?php echo $table['items'] ? s201_rank_table($table['items'][0], 0, 10, false) : s201_state($table, 'Giải chưa có thứ hạng.'); ?>
        <a class="s201-section-link" href="<?php echo esc_url(s201_url('standings')); ?>">Bảng các giải khác<?php echo s201_icon('go', 16); ?></a>
    </section>
</div>
<div class="s201-outer s201-telly">
    <?php
    echo $clips['items'] ? s201_section('Ti vi góc quán', s201_video_grid($clips), s201_url('highlights'), 'Thêm video') : '';
    echo s201_posts_zone('Bài mới đăng', 4);
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s201-prose s201-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

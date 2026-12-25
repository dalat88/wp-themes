<?php
defined('ABSPATH') || exit;

$next = s228_od_next(400, 8);
$live = s228_od_live();
$set = array_values(array_filter($next['items'], fn ($e) => !empty($e['od']['corner'])));
$list = array_slice($set, 0, 14);
usort($list, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$cards = array_slice(array_values(array_filter($next['items'], fn ($e) => !empty($e['od']['card']))), 0, 6);
$clips = s228_videos('latest', 3);
?>
<section class="s228-turf">
    <div class="s228-turf-spot">
        <h1>Kèo phạt góc hôm nay</h1>
        <p><?php echo $set ? count($set) . ' trận có mốc góc' : 'Chưa có mốc góc'; ?></p>
    </div>
    <?php echo implode('', array_map('s228_quarter', array_slice($set, 0, 4))); ?>
</section>
<div class="s228-crate">
    <?php echo s228_home_live($live); ?>
    <div class="s228-crate-main">
        <?php if ($list) : ?>
            <header class="s228-crate-head">
                <h2>Mốc góc theo giờ đá</h2>
                <?php echo s228_od_formats(); ?>
            </header>
            <div class="s228-prices-list s228-sheet"><?php echo implode('', array_map(fn ($e) => s228_od_row($e, array('corner', 'h1_corner', 'corner_ah')), $list)); ?></div>
            <p class="s228-crate-more"><a class="s228-button" href="<?php echo esc_url(s228_url('odds')); ?>">Xem cả ngày</a></p>
        <?php else : ?>
            <?php echo s228_state(array('state' => $next['items'] ? 'empty' : $next['state'], 'at' => $next['at']), 'Nguồn chưa mở mốc góc cho trận nào. Mốc thường có trong ngày đá.'); ?>
        <?php endif; ?>
        <?php echo s228_od_note(); ?>
    </div>
    <aside class="s228-crate-side">
        <?php echo s228_section('Đội được chờ nhiều góc hơn', s228_more_corners($set)); ?>
        <?php echo $cards ? s228_section('Mốc thẻ phạt', s228_bookings($cards), $cards[0]['ts'] < s228_day_ts(s228_day(1)) ? s228_view_link('card') : s228_view_link('card', s228_day(1)), 'Cả ngày') : ''; ?>
    </aside>
</div>
<div class="s228-crate-foot">
    <?php
    echo s228_posts_zone('Bài về bóng chết', 4);
    echo s228_section('Video vừa đăng', $clips['items'] ? s228_video_grid($clips) : '');
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s228-prose s228-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

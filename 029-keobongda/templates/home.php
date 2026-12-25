<?php
defined('ABSPATH') || exit;

$next = s230_od_next(400, 8);
$live = s230_od_live();
$set = array_values(array_filter($next['items'], fn ($e) => !empty($e['od']['mw'])));
$cover = $set[0] ?? null;
$stack = array_slice($set, 1, 5);
$inside = array_slice($set, 6, 18);
usort($inside, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$talks = array();
foreach ($stack as $e) {
    $m = s230_fb_match((int) $e['league']['id'], (int) $e['id']);
    $talks[] = $m['event'] ? s230_column($e, array_slice(s230_facts($m), 0, 4)) : '';
    if (count(array_filter($talks)) === 2) {
        break;
    }
}
$talks = implode('', $talks);
$clips = s230_videos('live', 3);
?>
<div class="s230-stand">
    <section class="s230-poster">
        <header class="s230-poster-mast">
            <h1>Kèo bóng đá hôm nay</h1>
            <p><span><?php echo esc_html(s230_weekday(s230_day()) . ', ' . s230_time('d/m/Y')); ?></span><span><?php echo $set ? count($set) . ' trận có giá' : 'Chưa có giá'; ?></span></p>
        </header>
        <?php echo $cover ? s230_cover($cover) : s230_none($next, 'Nguồn chưa mở giá cho hôm nay và ngày mai.'); ?>
    </section>
    <?php if ($stack) : ?>
        <section class="s230-pile">
            <h2>Báo bày cạnh</h2>
            <?php echo implode('', array_map('s230_paper', $stack)); ?>
        </section>
    <?php endif; ?>
</div>
<div class="s230-shelf">
    <?php echo s230_home_live($live); ?>
    <?php if ($inside) : ?>
        <section class="s230-inside">
            <header class="s230-inside-head">
                <h2>Trang trong: giá các trận khác</h2>
                <?php echo s230_od_formats(); ?>
            </header>
            <div class="s230-adverts"><?php echo implode('', array_map('s230_advert', $inside)); ?></div>
            <p class="s230-inside-more"><a class="s230-button" href="<?php echo esc_url(s230_url('odds')); ?>">Lật sang bảng giá đủ</a></p>
        </section>
    <?php endif; ?>
    <?php
    echo s230_od_note();
    echo $talks !== '' ? s230_section('Cột soi kèo', '<div class="s230-columns">' . $talks . '</div>', s230_url('tips'), 'Đọc các trận lớn') : '';
    echo s230_posts_zone('Bài mới ra sạp', 4);
    echo s230_section('Quầy video', $clips['items'] ? s230_video_grid($clips) : '');
    ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s230-prose s230-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

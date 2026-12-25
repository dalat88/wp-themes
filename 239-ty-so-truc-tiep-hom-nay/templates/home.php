<?php
defined('ABSPATH') || exit;

$day = s104_fb_day(s104_day());
$live = s104_fb_live();
$hot = s104_fb_hot(30);
$n = s104_event_counts($day['items']);
$table = s104_fb_table(S104_SITE['top_leagues'][0]);
?>
<header class="s104-holder s104-anthem">
    <h1>Tỷ số trực tiếp <em>hôm nay</em></h1>
    <ul>
        <li><b><?php echo count($live['items']); ?></b> đang đá</li>
        <li><b><?php echo $n['ns']; ?></b> chưa đá</li>
        <li><b><?php echo $n['ft']; ?></b> hết giờ</li>
    </ul>
</header>
<div class="s104-holder"><?php echo s104_live('axis', s104_axis($day, $live, $hot) . s104_stamp($live)); ?></div>
<?php if ($reads = s104_posts(6)) : ?>
    <section class="s104-holder s104-added">
        <h2><b>90+</b><span>Bù giờ để đọc</span></h2>
        <?php echo s104_post_grid($reads); ?>
        <p class="s104-axis-more"><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở kho tư liệu</a></p>
    </section>
<?php endif; ?>
<section class="s104-holder s104-ladder">
    <header>
        <h2><?php echo esc_html($table['league']['name']); ?></h2>
        <p>Thứ hạng sau các trận đã hết giờ.</p>
        <nav aria-label="Bảng xếp hạng các giải">
            <?php foreach (array_slice(s104_top_leagues(), 1) as $l) : ?>
                <a href="<?php echo esc_url(s104_url('standings', array($l['id'], $l['name']))); ?>"><?php echo esc_html($l['name']); ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <?php echo $table['items'] ? s104_rank_table($table['items'][0], (int) $table['league']['id'], 10) : s104_state($table, 'Bảng xếp hạng chưa có dữ liệu.'); ?>
</section>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s104-prose s104-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

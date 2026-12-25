<?php
defined('ABSPATH') || exit;

$day = s111_fb_day(s111_day());
$hot = s111_fb_hot(400);
$n = s111_event_counts($day['items']);
$all = s111_url('fixtures');
$leaves = s111_leaves($hot['items'], 3, 5);
?>
<div class="s111-desk">
    <header class="s111-desk-head">
        <h1>Lịch thi đấu bóng đá hôm nay</h1>
        <p><?php echo esc_html($n['all'] ? $n['all'] . ' trận trong ngày, ' . $n['ns'] . ' trận chưa đá' . ($n['live'] ? ', ' . $n['live'] . ' trận đang đá' : '') . '. Giờ Việt Nam.' : 'Nguồn chưa có trận nào cho hôm nay.'); ?></p>
    </header>
    <?php echo s111_live('home', $day['items'] ? s111_state($day, '') . s111_slots($day['items'], 9) : s111_state($day, 'Hôm nay nguồn không xếp trận nào. Bạn có thể bóc tờ ngày mai ở cuốn lịch bên trái.')); ?>
    <p class="s111-desk-all"><a class="s111-button" href="<?php echo esc_url($all); ?>">Mở đủ <?php echo (int) $n['all']; ?> trận, xếp theo giải<?php echo s111_icon('go', 18); ?></a></p>
    <?php echo s111_section('Ba tờ kế tiếp', $leaves, $all, 'Chọn ngày khác'); ?>
    <section class="s111-section">
        <header class="s111-section-head"><h2 class="s111-section-title">Lịch riêng từng giải</h2><a class="s111-section-link" href="<?php echo esc_url(s111_url('leagues')); ?>">Mọi giải<?php echo s111_icon('go', 16); ?></a></header>
        <ul class="s111-cups">
            <?php foreach (s111_top_leagues() as $l) : ?>
                <li><a href="<?php echo esc_url($l['url']); ?>"><?php echo s111_league_mark($l); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php echo s111_section('Ghi chú kẹp trong lịch', s111_post_grid(s111_posts(8)), (string) get_permalink((int) get_option('page_for_posts')), 'Đọc hết'); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s111-prose s111-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

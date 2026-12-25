<?php
defined('ABSPATH') || exit;

$north = s158_lot_history('mb', 1);
$draw = $north['items'][0] ?? null;
$s = s158_lot_stats('mb', 30);
$posts = (string) get_permalink((int) get_option('page_for_posts'));
?>
<section class="s158-opening">
    <h1><span>Thống kê loto</span> <span>đầu và đuôi</span></h1>
    <p class="s158-opening-day"><span>Miền Bắc</span> <span><?php echo esc_html($draw ? s158_day_label($draw['day']) : ''); ?></span></p>
    <?php echo s158_live('rail', $draw ? s158_track($draw['boards'][0], $s['count']) : s158_none($north, 'Chưa có kỳ nào để xếp.'), s158_draw_zone(), $draw['day'] ?? ''); ?>
    <p class="s158-opening-note">Số ngoài cùng là tổng <?php echo (int) $s['draws']; ?> kỳ. Cặp tô đậm là giải đặc biệt. Chạm một cặp để thấy nó đứng ở cả hai bên.</p>
</section>
<section class="s158-scales">
    <?php foreach (array('mn', 'mt') as $region) : ?>
        <?php $list = s158_lot_history($region, 1); ?>
        <div class="s158-pan s158-pan-<?php echo esc_attr($region); ?>">
            <h2><a href="<?php echo esc_url(s158_url('lot-region', array($region))); ?>"><?php echo esc_html(S158_REGIONS[$region][0]); ?></a></h2>
            <p><?php echo esc_html($list['items'] ? s158_day_label($list['items'][0]['day']) : ''); ?></p>
            <?php echo s158_live('pan-' . $region, $list['items'] ? s158_balance($list['items'][0], true) : s158_state($list, 'Chưa có kết quả.'), s158_draw_zone(), $list['items'][0]['day'] ?? ''); ?>
        </div>
    <?php endforeach; ?>
</section>
<section class="s158-fulcrum">
    <div class="s158-fulcrum-side">
        <h2>Dò vé</h2>
        <?php echo s158_ticket_form(); ?>
    </div>
    <div class="s158-pan s158-pan-mb">
        <h2><a href="<?php echo esc_url(s158_url('lot-region', array('mb'))); ?>">Miền Bắc</a></h2>
        <p><?php echo esc_html($draw ? s158_day_label($draw['day']) : ''); ?></p>
        <?php echo s158_live('pan-mb', $draw ? s158_balance($draw) : s158_none($north, 'Chưa có kết quả.'), s158_draw_zone(), $draw['day'] ?? ''); ?>
    </div>
    <div class="s158-fulcrum-side">
        <h2>Giờ quay</h2>
        <?php foreach (array('mn', 'mt', 'mb') as $region) : ?>
            <?php echo s158_countdown(s158_region_next($region), S158_REGIONS[$region][0]); ?>
        <?php endforeach; ?>
    </div>
</section>
<?php if ($s['draws']) : ?>
    <section class="s158-mirror">
        <div class="s158-mirror-a">
            <h2>Số lộn soi nhau qua trục</h2>
            <p>Số kép từ 00 tới 99 đứng giữa. Bên trái là 70, bên phải là 07, cứ thế từng đôi đối nhau.</p>
        </div>
        <div class="s158-mirror-b">
            <h3>Đậm là về dày</h3>
            <p>Miền Bắc, <?php echo (int) $s['draws']; ?> kỳ tới <?php echo esc_html(s158_time('d/m', s158_day_ts($s['to']))); ?>. Màu đậm kể chuyện đã qua, không báo trước kỳ sau.</p>
            <a class="s158-expand" href="<?php echo esc_url(s158_url('lot-stats')); ?>">Đổi miền, đổi số kỳ</a>
        </div>
        <?php echo s158_heat($s['count']); ?>
        <div class="s158-mirror-c">
            <h3>Về nhiều</h3>
            <?php echo s158_weights($s['hot'], 'lần'); ?>
        </div>
        <div class="s158-mirror-d">
            <h3>Vắng lâu</h3>
            <?php echo s158_weights($s['cold'], 'kỳ'); ?>
        </div>
    </section>
<?php endif; ?>
<?php if ($reads = s158_posts(8)) : ?>
    <section class="s158-reads">
        <h2>Bài đọc hai bên đường ray</h2>
        <?php echo s158_post_grid($reads); ?>
        <p><a class="s158-expand" href="<?php echo esc_url($posts); ?>">Mở tất cả bài viết</a></p>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s158-prose s158-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

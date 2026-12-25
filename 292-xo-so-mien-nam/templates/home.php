<?php
defined('ABSPATH') || exit;

$list = s154_lot_history('mn', 1);
$draw = $list['items'][0] ?? null;
$stats = s154_lot_stats('mn', 30);
$top = max(1, (int) max($stats['hot'] ?: array(1)));
?>
<section class="s154-scene">
    <div class="s154-container s154-scene-in">
        <div class="s154-scene-say">
            <h1>Xổ số miền Nam <span><?php echo esc_html($draw ? mb_strtolower(s154_weekday($draw['day'])) . ' ' . s154_time('d/m', s154_day_ts($draw['day'])) : s154_time('d/m')); ?></span></h1>
            <?php echo s154_countdown(s154_region_next('mn'), 'Ghe kế tiếp ghé lúc'); ?>
        </div>
        <?php echo s154_live('fleet', $draw ? s154_fleet($draw) : s154_none($list, 'Chưa có ghe nào ghé bến.'), s154_draw_zone(), $draw['day'] ?? ''); ?>
    </div>
    <div class="s154-scene-water" aria-hidden="true"></div>
</section>
<div class="s154-deep">
    <div class="s154-container s154-deep-in">
        <div>
            <h2>Đủ 18 số mỗi đài</h2>
            <?php echo s154_live('home', $draw ? s154_ui_board($draw) : '', s154_draw_zone(), $draw['day'] ?? ''); ?>
        </div>
        <aside>
            <h2>Dò vé trên tay</h2>
            <?php echo s154_ticket_form('', '', (string) ($draw['boards'][0]['id'] ?? '')); ?>
            <h2>Coi lại kỳ khác</h2>
            <ul class="s154-quay">
                <?php foreach (array_slice(s154_lot_history('mn', 6)['items'], 1) as $d) : ?>
                    <li><a href="<?php echo esc_url(s154_url('lot-region', array('mn', $d['day']))); ?>"><b><?php echo esc_html(s154_weekday($d['day'], true) . ' ' . s154_time('d/m', s154_day_ts($d['day']))); ?></b><span><?php echo esc_html(implode(', ', array_column($d['boards'], 'name'))); ?></span></a></li>
                <?php endforeach; ?>
            </ul>
        </aside>
    </div>
</div>
<section class="s154-week-market s154-container">
    <h2>Phiên chợ trong tuần</h2>
    <p>Mỗi ngày ba đài ghé bến, thứ Bảy thêm một. Bấm tên đài để coi riêng.</p>
    <?php echo s154_market(); ?>
</section>
<section class="s154-orchard">
    <div class="s154-container">
        <h2>Mười cặp số cuối về nhiều nhất</h2>
        <p>Đếm từ <?php echo (int) $stats['draws']; ?> ngày quay gần đây của mọi đài miền Nam. Về nhiều hồi trước không làm kỳ sau dễ về hơn.</p>
        <?php if ($stats['draws']) : ?>
            <ol>
                <?php foreach (array_slice($stats['hot'], 0, 10, true) as $n => $k) : ?>
                    <li class="s154-fruit-<?php echo (int) ceil(4 * ($k / $top - 0.6) / 0.4); ?>"><b><?php echo esc_html((string) $n); ?></b><span><?php echo (int) $k; ?> lần</span></li>
                <?php endforeach; ?>
            </ol>
        <?php else : ?>
            <?php echo s154_none($stats, 'Chưa đủ ngày quay để đếm.'); ?>
        <?php endif; ?>
        <a class="s154-button" href="<?php echo esc_url(s154_url('lot-stats')); ?>">Coi đủ 00 tới 99</a>
    </div>
</section>
<?php if ($reads = s154_posts(8)) : ?>
    <section class="s154-tales s154-container">
        <h2>Chuyện kể trên ghe</h2>
        <?php echo s154_post_grid($reads); ?>
        <p><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Đọc thêm bài khác</a></p>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s154-prose s154-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

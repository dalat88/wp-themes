<?php
defined('ABSPATH') || exit;

$soon = array();
foreach (array_keys(S167_VIETLOTT) as $game) {
    $list = s167_vl($game, 1);
    if ($list['next']) {
        $soon[] = array($list['next'], $list['name'], $game);
    }
}
sort($soon);
$stats = s167_vl_stats('power655', 60);
?>
<div class="s167-shellbox s167-hall">
    <header class="s167-hall-head">
        <div>
            <h1>Kết quả Vietlott hôm nay</h1>
            <p><?php echo esc_html(s167_weekday(s167_day()) . ', ' . s167_time('d/m/Y')); ?>. Mỗi loại vé một ngăn, kéo ra để xem đủ kỳ quay.</p>
        </div>
        <button type="button" class="s167-hall-all" data-all aria-pressed="false">Mở cả bảy ngăn</button>
    </header>
    <?php echo s167_live('cabinet', s167_cabinet(false) . s167_stamp(s167_vl('power655', 1))); ?>
</div>
<?php if ($soon) : ?>
    <section class="s167-shellbox s167-queue">
        <h2>Ngăn nào sắp có số mới</h2>
        <ol>
            <?php foreach ($soon as [$ts, $name, $game]) : ?>
                <li class="s167-tone-<?php echo esc_attr($game); ?>"><a href="<?php echo esc_url(s167_url('vl-game', array($game))); ?>"><time datetime="<?php echo esc_attr(s167_time('c', $ts)); ?>"><?php echo esc_html(s167_time('H:i', $ts)); ?></time><b><?php echo esc_html($name); ?></b><small><?php echo esc_html(s167_day_label(s167_time('Y-m-d', $ts))); ?></small></a></li>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>
<?php if ($reads = s167_posts(9)) : ?>
    <div class="s167-shellbox s167-shelf">
        <?php echo s167_section('Đọc kết quả cho đúng', s167_post_grid($reads), (string) get_permalink((int) get_option('page_for_posts')), 'Mọi bài'); ?>
    </div>
<?php endif; ?>
<?php if ($stats['draws']) : ?>
    <div class="s167-shellbox s167-tone-power655 s167-shelf">
        <?php echo s167_section('Power 6/55 trong ' . $stats['draws'] . ' kỳ', s167_heat($stats['count']) . '<p class="s167-helpline">Số lần mỗi số đã ra ở sáu vị trí chính. Đây là ghi chép, không phải căn cứ để đoán kỳ sau.</p>', s167_url('vl-stats'), 'Tần suất loại vé khác'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s167-prose s167-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

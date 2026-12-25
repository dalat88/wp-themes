<?php
defined('ABSPATH') || exit;

$today = s186_es_day(s186_day());
$n = s186_event_counts($today['items']);
$next = s186_es_next(60, 6);
$past = s186_es_past(8);
$first = null;
foreach ($next['items'] as $e) {
    $first = $first ?? ($e['state'] === 'ns' && $e['ts'] > time() ? $e : null);
}
$plan = count($today['items']) >= 4 ? $today['items'] : $next['items'];
$notes = s186_posts(8);
$read = (string) get_permalink((int) get_option('page_for_posts'));
?>
<div class="s186-sheet">
    <?php echo s186_rulers(); ?>
    <section class="s186-plot">
        <div class="s186-plot-say">
            <h1>CS2 hôm nay, mặt bằng <?php echo count(s186_event_groups($plan)); ?> giải</h1>
            <p><?php echo $n['all'] ? '<b>' . $n['live'] . '</b> trận đang đấu, <b>' . $n['ns'] . '</b> trận chờ giờ, <b>' . $n['ft'] . '</b> trận đã xong.' : 'Hôm nay nguồn không xếp trận nào. Mặt bằng dưới đây là các ngày tới.'; ?> Mỗi phòng là một giải, giờ Việt Nam.</p>
        </div>
        <?php echo s186_fuse($first); ?>
    </section>
    <div class="s186-nowon-zone" id="s186-plan" data-live>
        <?php echo $plan ? '<div class="s186-plan">' . s186_rooms($plan, 7) . '</div>' : s186_none($today, 'Nguồn chưa có trận CS2 nào cho hôm nay và sáu ngày tới.'); ?>
        <?php echo s186_stamp($today); ?>
    </div>
    <p class="s186-plan-more"><a class="s186-button" href="<?php echo esc_url(s186_url('es-day')); ?>">Mở bảng kê đủ <?php echo (int) $n['all']; ?> trận</a></p>
    <?php if ($today['items']) : ?>
        <section class="s186-cut">
            <h2>Mặt cắt theo giờ</h2>
            <p>Cột càng cao, giờ đó càng nhiều trận bắt đầu. Vạch cam là lúc này.</p>
            <?php echo s186_profile($today['items']); ?>
        </section>
    <?php endif; ?>
    <?php if ($past['items']) : ?>
        <section class="s186-cut">
            <header><h2>Vừa nghiệm thu</h2><a href="<?php echo esc_url(s186_url('es-results')); ?>">Kết quả gần đây</a></header>
            <div class="s186-bill"><?php echo implode('', array_map('s186_ui_event', $past['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php if ($notes) : ?>
        <section class="s186-cut s186-cut-notes">
            <header><h2>Ghi chú trên bản vẽ</h2><a href="<?php echo esc_url($read); ?>">Mọi ghi chú</a></header>
            <div class="s186-callouts">
                <div><?php echo implode('', array_map('s186_ui_post', array_slice($notes, 0, 4))); ?></div>
                <?php echo s186_canister(); ?>
                <div><?php echo implode('', array_map('s186_ui_post', array_slice($notes, 4))); ?></div>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s186-prose s186-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>

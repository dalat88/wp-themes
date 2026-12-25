<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array(TSK_SEO_PAGES['compare']['label'])), $ctx['h1'] ?? $ctx['title'], tsk_seo_text('compare', 'short')); ?>
        <?php $rows = tsk_mk_next(24);
        $list = array_slice(array_values(array_filter($rows, fn ($m) => count($m['src']) > 1)), 0, 24); ?>
        <ul class="tsk-sourceset">
            <?php foreach (tsk_mk_sources($rows) as $book => $s) : ?>
                <li><b><?php echo esc_html($book); ?></b><span><em><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</em>biên 1X2</span><span><em><?php echo (int) round($s['best']); ?>%</em>giá tốt nhất</span><span><em><?php echo (int) $s['n']; ?></em>trận</span></li>
            <?php endforeach; ?>
        </ul>
        <section class="tsk-bay"><?php echo $list ? implode('', array_map('tsk_mk_compare_card', $list)) : tsk_empty('Chưa có trận nào có giá từ hai nguồn trở lên.'); ?></section>
        <p class="tsk-pricelist-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Ô tô nền là giá cao nhất. Biên thấp không chứng minh một đơn vị đáng tin. Chỉ để tham khảo, 18+.</p>
        <?php echo tsk_intro('compare'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

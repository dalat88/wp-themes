<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array(XLT_SEO_PAGES['compare']['label'])), $ctx['h1'] ?? $ctx['title'], xlt_seo_text('compare', 'short')); ?>
        <?php $rows = xlt_mk_next(24);
        $list = array_slice(array_values(array_filter($rows, fn ($m) => count($m['src']) > 1)), 0, 24); ?>
        <ul class="xlt-sourceset">
            <?php foreach (xlt_mk_sources($rows) as $book => $s) : ?>
                <li><b><?php echo esc_html($book); ?></b><span><em><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</em>biên 1X2</span><span><em><?php echo (int) round($s['best']); ?>%</em>giá tốt nhất</span><span><em><?php echo (int) $s['n']; ?></em>trận</span></li>
            <?php endforeach; ?>
        </ul>
        <section class="xlt-shelf"><?php echo $list ? implode('', array_map('xlt_mk_compare_card', $list)) : xlt_empty('Chưa có trận nào có giá từ hai nguồn trở lên.'); ?></section>
        <p class="xlt-trading-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Ô tô nền là giá cao nhất. Biên thấp không chứng minh một đơn vị đáng tin. Chỉ để tham khảo, 18+.</p>
        <?php echo xlt_intro('compare'); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

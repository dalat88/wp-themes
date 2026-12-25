<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array(NCB_SEO_PAGES['compare']['label'])), $ctx['h1'] ?? $ctx['title'], ncb_seo_text('compare', 'short')); ?>
        <?php $rows = ncb_mk_next(24);
        $list = array_slice(array_values(array_filter($rows, fn ($m) => count($m['src']) > 1)), 0, 24); ?>
        <ul class="ncb-bookset">
            <?php foreach (ncb_mk_sources($rows) as $book => $s) : ?>
                <li><b><?php echo esc_html($book); ?></b><span><em><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</em>biên 1X2</span><span><em><?php echo (int) round($s['best']); ?>%</em>giá tốt nhất</span><span><em><?php echo (int) $s['n']; ?></em>trận</span></li>
            <?php endforeach; ?>
        </ul>
        <section class="ncb-unit"><?php echo $list ? implode('', array_map('ncb_mk_compare_card', $list)) : ncb_empty('Chưa có trận nào có giá từ hai nguồn trở lên.'); ?></section>
        <p class="ncb-pricelist-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Ô tô nền là giá cao nhất. Biên thấp không chứng minh một đơn vị đáng tin. Chỉ để tham khảo, 18+.</p>
        <?php echo ncb_intro('compare'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array(TLP_SEO_PAGES['compare']['label'])), $ctx['h1'] ?? $ctx['title'], tlp_seo_text('compare', 'short')); ?>
        <?php $rows = tlp_mk_next(24);
        $list = array_slice(array_values(array_filter($rows, fn ($m) => count($m['src']) > 1)), 0, 24); ?>
        <ul class="tlp-sourceset">
            <?php foreach (tlp_mk_sources($rows) as $book => $s) : ?>
                <li><b><?php echo esc_html($book); ?></b><span><em><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</em>biên 1X2</span><span><em><?php echo (int) round($s['best']); ?>%</em>giá tốt nhất</span><span><em><?php echo (int) $s['n']; ?></em>trận</span></li>
            <?php endforeach; ?>
        </ul>
        <section class="tlp-pane"><?php echo $list ? implode('', array_map('tlp_mk_compare_card', $list)) : tlp_empty('Chưa có trận nào có giá từ hai nguồn trở lên.'); ?></section>
        <p class="tlp-bazaar-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Ô tô nền là giá cao nhất. Biên thấp không chứng minh một đơn vị đáng tin. Chỉ để tham khảo, 18+.</p>
        <?php echo tlp_intro('compare'); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

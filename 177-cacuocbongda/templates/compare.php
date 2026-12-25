<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array(CCB_SEO_PAGES['compare']['label'])), $ctx['h1'] ?? $ctx['title'], ccb_seo_text('compare', 'short')); ?>
        <?php $rows = ccb_mk_next(24);
        $list = array_slice(array_values(array_filter($rows, fn ($m) => count($m['src']) > 1)), 0, 24); ?>
        <ul class="ccb-origins">
            <?php foreach (ccb_mk_sources($rows) as $book => $s) : ?>
                <li><b><?php echo esc_html($book); ?></b><span><em><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</em>biên 1X2</span><span><em><?php echo (int) round($s['best']); ?>%</em>giá tốt nhất</span><span><em><?php echo (int) $s['n']; ?></em>trận</span></li>
            <?php endforeach; ?>
        </ul>
        <section class="ccb-pane"><?php echo $list ? implode('', array_map('ccb_mk_compare_card', $list)) : ccb_empty('Chưa có trận nào có giá từ hai nguồn trở lên.'); ?></section>
        <p class="ccb-figures-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Ô tô nền là giá cao nhất. Biên thấp không chứng minh một đơn vị đáng tin. Chỉ để tham khảo, 18+.</p>
        <?php echo ccb_intro('compare'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

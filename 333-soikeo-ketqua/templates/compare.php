<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array(SKKQ_SEO_PAGES['compare']['label'])), $ctx['h1'] ?? $ctx['title'], skkq_seo_text('compare', 'short')); ?>
        <?php $rows = skkq_mk_next(24);
        $list = array_slice(array_values(array_filter($rows, fn ($m) => count($m['src']) > 1)), 0, 24); ?>
        <ul class="skkq-bookset">
            <?php foreach (skkq_mk_sources($rows) as $book => $s) : ?>
                <li><b><?php echo esc_html($book); ?></b><span><em><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</em>biên 1X2</span><span><em><?php echo (int) round($s['best']); ?>%</em>giá tốt nhất</span><span><em><?php echo (int) $s['n']; ?></em>trận</span></li>
            <?php endforeach; ?>
        </ul>
        <section class="skkq-slab"><?php echo $list ? implode('', array_map('skkq_mk_compare_card', $list)) : skkq_empty('Chưa có trận nào có giá từ hai nguồn trở lên.'); ?></section>
        <p class="skkq-figures-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Ô tô nền là giá cao nhất. Biên thấp không chứng minh một đơn vị đáng tin. Chỉ để tham khảo, 18+.</p>
        <?php echo skkq_intro('compare'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

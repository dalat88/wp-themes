<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array(TYL_SEO_PAGES['compare']['label'])), $ctx['h1'] ?? $ctx['title'], tyl_seo_text('compare', 'short')); ?>
        <?php $rows = tyl_mk_next(24);
        $list = array_slice(array_values(array_filter($rows, fn ($m) => count($m['src']) > 1)), 0, 24); ?>
        <ul class="tyl-issuerset">
            <?php foreach (tyl_mk_sources($rows) as $book => $s) : ?>
                <li><b><?php echo esc_html($book); ?></b><span><em><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</em>biên 1X2</span><span><em><?php echo (int) round($s['best']); ?>%</em>giá tốt nhất</span><span><em><?php echo (int) $s['n']; ?></em>trận</span></li>
            <?php endforeach; ?>
        </ul>
        <section class="tyl-frame"><?php echo $list ? implode('', array_map('tyl_mk_compare_card', $list)) : tyl_empty('Chưa có trận nào có giá từ hai nguồn trở lên.'); ?></section>
        <p class="tyl-bazaar-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Ô tô nền là giá cao nhất. Biên thấp không chứng minh một đơn vị đáng tin. Chỉ để tham khảo, 18+.</p>
        <?php echo tyl_intro('compare'); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

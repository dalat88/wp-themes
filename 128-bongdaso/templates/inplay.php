<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array(BDS_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], bds_seo_text('inplay', 'short')); ?>
        <section class="bds-pane" data-inplay="0"><?php echo bds_mk_inplay_html(); ?></section>
        <p class="bds-figures-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo bds_intro('inplay'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

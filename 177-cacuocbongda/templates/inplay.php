<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array(CCB_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], ccb_seo_text('inplay', 'short')); ?>
        <section class="ccb-pane" data-inplay="0"><?php echo ccb_mk_inplay_html(); ?></section>
        <p class="ccb-figures-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo ccb_intro('inplay'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

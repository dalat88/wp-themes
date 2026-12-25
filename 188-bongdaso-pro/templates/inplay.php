<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array(BDP_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], bdp_seo_text('inplay', 'short')); ?>
        <section class="bdp-compartment" data-inplay="0"><?php echo bdp_mk_inplay_html(); ?></section>
        <p class="bdp-valuations-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo bdp_intro('inplay'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

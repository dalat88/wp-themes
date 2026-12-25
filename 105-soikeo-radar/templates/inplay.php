<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array(SKRA_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], skra_seo_text('inplay', 'short')); ?>
        <section class="skra-tray" data-inplay="0"><?php echo skra_mk_inplay_html(); ?></section>
        <p class="skra-rates-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo skra_intro('inplay'); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

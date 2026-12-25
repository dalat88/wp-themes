<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(array(array(KNP_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], knp_seo_text('extra', 'short')); ?>
        <?php echo knp_mk_extra_tabs(knp_mk_next(24, 60)); ?>
        <?php echo knp_intro('extra'); ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

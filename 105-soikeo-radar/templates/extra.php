<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array(SKRA_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skra_seo_text('extra', 'short')); ?>
        <?php echo skra_mk_extra_tabs(skra_mk_next(24, 60)); ?>
        <?php echo skra_intro('extra'); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

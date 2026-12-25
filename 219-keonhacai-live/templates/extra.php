<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array(KNL_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], knl_seo_text('extra', 'short')); ?>
        <?php echo knl_mk_extra_tabs(knl_mk_next(24, 60)); ?>
        <?php echo knl_intro('extra'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array(SKGD_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skgd_seo_text('extra', 'short')); ?>
        <?php echo skgd_mk_extra_tabs(skgd_mk_next(24, 60)); ?>
        <?php echo skgd_intro('extra'); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

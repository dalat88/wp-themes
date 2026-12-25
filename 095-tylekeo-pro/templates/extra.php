<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array(TLP_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tlp_seo_text('extra', 'short')); ?>
        <?php echo tlp_mk_extra_tabs(tlp_mk_next(24, 60)); ?>
        <?php echo tlp_intro('extra'); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

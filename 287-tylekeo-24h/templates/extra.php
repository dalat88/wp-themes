<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(array(array(TLH_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tlh_seo_text('extra', 'short')); ?>
        <?php echo tlh_mk_extra_tabs(tlh_mk_next(24, 60)); ?>
        <?php echo tlh_intro('extra'); ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

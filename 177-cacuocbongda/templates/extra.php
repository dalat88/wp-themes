<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array(CCB_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], ccb_seo_text('extra', 'short')); ?>
        <?php echo ccb_mk_extra_tabs(ccb_mk_next(24, 60)); ?>
        <?php echo ccb_intro('extra'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

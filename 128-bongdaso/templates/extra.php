<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array(BDS_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], bds_seo_text('extra', 'short')); ?>
        <?php echo bds_mk_extra_tabs(bds_mk_next(24, 60)); ?>
        <?php echo bds_intro('extra'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

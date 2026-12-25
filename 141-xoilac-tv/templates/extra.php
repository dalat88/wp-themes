<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array(XLT_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], xlt_seo_text('extra', 'short')); ?>
        <?php echo xlt_mk_extra_tabs(xlt_mk_next(24, 60)); ?>
        <?php echo xlt_intro('extra'); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

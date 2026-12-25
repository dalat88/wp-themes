<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array(BDP_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], bdp_seo_text('extra', 'short')); ?>
        <?php echo bdp_mk_extra_tabs(bdp_mk_next(24, 60)); ?>
        <?php echo bdp_intro('extra'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

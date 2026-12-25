<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array(MCN_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], mcn_seo_text('extra', 'short')); ?>
        <?php echo mcn_mk_extra_tabs(mcn_mk_next(24, 60)); ?>
        <?php echo mcn_intro('extra'); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

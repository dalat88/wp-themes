<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array(XLC_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], xlc_seo_text('extra', 'short')); ?>
        <?php echo xlc_mk_extra_tabs(xlc_mk_next(24, 60)); ?>
        <?php echo xlc_intro('extra'); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

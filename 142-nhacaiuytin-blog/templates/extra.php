<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array(NCB_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], ncb_seo_text('extra', 'short')); ?>
        <?php echo ncb_mk_extra_tabs(ncb_mk_next(24, 60)); ?>
        <?php echo ncb_intro('extra'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

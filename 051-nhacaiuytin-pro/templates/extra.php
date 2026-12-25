<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array(NCP_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], ncp_seo_text('extra', 'short')); ?>
        <?php echo ncp_mk_extra_tabs(ncp_mk_next(24, 60)); ?>
        <?php echo ncp_intro('extra'); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

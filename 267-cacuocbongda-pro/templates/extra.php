<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
get_header();
?>
<div class="ccp-container ccp-mesh">
    <div class="ccp-flow">
        <?php echo ccp_page_top(array(array(CCP_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], ccp_seo_text('extra', 'short')); ?>
        <?php echo ccp_mk_extra_tabs(ccp_mk_next(24, 60)); ?>
        <?php echo ccp_intro('extra'); ?>
    </div>
    <aside class="ccp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

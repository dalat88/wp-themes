<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array(NWG_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], nwg_seo_text('extra', 'short')); ?>
        <?php echo nwg_mk_extra_tabs(nwg_mk_next(24, 60)); ?>
        <?php echo nwg_intro('extra'); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

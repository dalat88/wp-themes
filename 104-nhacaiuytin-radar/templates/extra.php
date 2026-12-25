<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(array(array(UTRA_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utra_seo_text('extra', 'short')); ?>
        <?php echo utra_mk_extra_tabs(utra_mk_next(24, 60)); ?>
        <?php echo utra_intro('extra'); ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

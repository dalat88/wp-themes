<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array(SKVD_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skvd_seo_text('extra', 'short')); ?>
        <?php echo skvd_mk_extra_tabs(skvd_mk_next(24, 60)); ?>
        <?php echo skvd_intro('extra'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

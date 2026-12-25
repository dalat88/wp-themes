<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array(UTGD_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utgd_seo_text('extra', 'short')); ?>
        <?php echo utgd_mk_extra_tabs(utgd_mk_next(24, 60)); ?>
        <?php echo utgd_intro('extra'); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

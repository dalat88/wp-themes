<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array(KNM_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], knm_seo_text('extra', 'short')); ?>
        <?php echo knm_mk_extra_tabs(knm_mk_next(24, 60)); ?>
        <?php echo knm_intro('extra'); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

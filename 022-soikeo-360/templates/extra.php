<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(array(array(SKTS_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skts_seo_text('extra', 'short')); ?>
        <?php echo skts_mk_extra_tabs(skts_mk_next(24, 60)); ?>
        <?php echo skts_intro('extra'); ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

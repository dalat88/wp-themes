<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array(UTOU_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utou_seo_text('extra', 'short')); ?>
        <?php echo utou_mk_extra_tabs(utou_mk_next(24, 60)); ?>
        <?php echo utou_intro('extra'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

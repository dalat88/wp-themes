<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array(UTBI_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utbi_seo_text('extra', 'short')); ?>
        <?php echo utbi_mk_extra_tabs(utbi_mk_next(24, 60)); ?>
        <?php echo utbi_intro('extra'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array(UTLI_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utli_seo_text('extra', 'short')); ?>
        <?php echo utli_mk_extra_tabs(utli_mk_next(24, 60)); ?>
        <?php echo utli_intro('extra'); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

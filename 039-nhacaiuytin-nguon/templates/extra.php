<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array(UTNG_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utng_seo_text('extra', 'short')); ?>
        <?php echo utng_mk_extra_tabs(utng_mk_next(24, 60)); ?>
        <?php echo utng_intro('extra'); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

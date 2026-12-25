<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array(UTMW_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utmw_seo_text('extra', 'short')); ?>
        <?php echo utmw_mk_extra_tabs(utmw_mk_next(24, 60)); ?>
        <?php echo utmw_intro('extra'); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(array(array(KBO_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], kbo_seo_text('extra', 'short')); ?>
        <?php echo kbo_mk_extra_tabs(kbo_mk_next(24, 60)); ?>
        <?php echo kbo_intro('extra'); ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

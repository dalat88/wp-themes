<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array(SKPR_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], skpr_seo_text('extra', 'short')); ?>
        <?php echo skpr_mk_extra_tabs(skpr_mk_next(24, 60)); ?>
        <?php echo skpr_intro('extra'); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

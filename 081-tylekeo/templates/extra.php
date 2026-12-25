<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array(TLK_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tlk_seo_text('extra', 'short')); ?>
        <?php echo tlk_mk_extra_tabs(tlk_mk_next(24, 60)); ?>
        <?php echo tlk_intro('extra'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

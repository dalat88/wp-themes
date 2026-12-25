<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array(TNU_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tnu_seo_text('extra', 'short')); ?>
        <?php echo tnu_mk_extra_tabs(tnu_mk_next(24, 60)); ?>
        <?php echo tnu_intro('extra'); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

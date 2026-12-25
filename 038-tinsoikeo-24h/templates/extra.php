<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array(TSH_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], tsh_seo_text('extra', 'short')); ?>
        <?php echo tsh_mk_extra_tabs(tsh_mk_next(24, 60)); ?>
        <?php echo tsh_intro('extra'); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

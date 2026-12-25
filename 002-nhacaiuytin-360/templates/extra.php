<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array(UTTS_SEO_PAGES['extra']['label'])), $ctx['h1'] ?? $ctx['title'], utts_seo_text('extra', 'short')); ?>
        <?php echo utts_mk_extra_tabs(utts_mk_next(24, 60)); ?>
        <?php echo utts_intro('extra'); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

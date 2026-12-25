<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array(UTLI_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utli_seo_text('videos', 'short')); ?>
        <?php $v = utli_mk_videos(); ?>
        <?php echo $v['news'] ? utli_card('Bản tin mới nhất', utli_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utli_card($list['title'], utli_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utli_intro('videos'); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

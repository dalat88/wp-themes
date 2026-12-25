<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array(SKLI_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skli_seo_text('videos', 'short')); ?>
        <?php $v = skli_mk_videos(); ?>
        <?php echo $v['news'] ? skli_card('Bản tin mới nhất', skli_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skli_card($list['title'], skli_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skli_intro('videos'); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array(SKGD_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skgd_seo_text('videos', 'short')); ?>
        <?php $v = skgd_mk_videos(); ?>
        <?php echo $v['news'] ? skgd_card('Bản tin mới nhất', skgd_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skgd_card($list['title'], skgd_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skgd_intro('videos'); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

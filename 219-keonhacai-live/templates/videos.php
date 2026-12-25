<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array(KNL_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], knl_seo_text('videos', 'short')); ?>
        <?php $v = knl_mk_videos(); ?>
        <?php echo $v['news'] ? knl_card('Bản tin mới nhất', knl_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo knl_card($list['title'], knl_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo knl_intro('videos'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

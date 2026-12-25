<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top(array(array(NCU_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], ncu_seo_text('videos', 'short')); ?>
        <?php $v = ncu_mk_videos(); ?>
        <?php echo $v['news'] ? ncu_card('Bản tin mới nhất', ncu_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo ncu_card($list['title'], ncu_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo ncu_intro('videos'); ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

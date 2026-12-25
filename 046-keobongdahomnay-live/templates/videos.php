<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array(KBL_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], kbl_seo_text('videos', 'short')); ?>
        <?php $v = kbl_mk_videos(); ?>
        <?php echo $v['news'] ? kbl_card('Bản tin mới nhất', kbl_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo kbl_card($list['title'], kbl_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo kbl_intro('videos'); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

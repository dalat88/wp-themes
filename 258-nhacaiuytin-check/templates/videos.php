<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
get_header();
?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array(NCC_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], ncc_seo_text('videos', 'short')); ?>
        <?php $v = ncc_mk_videos(); ?>
        <?php echo $v['news'] ? ncc_card('Bản tin mới nhất', ncc_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo ncc_card($list['title'], ncc_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo ncc_intro('videos'); ?>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array(KQB_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], kqb_seo_text('videos', 'short')); ?>
        <?php $v = kqb_mk_videos(); ?>
        <?php echo $v['news'] ? kqb_card('Bản tin mới nhất', kqb_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo kqb_card($list['title'], kqb_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo kqb_intro('videos'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

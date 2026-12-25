<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array(TLP_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], tlp_seo_text('videos', 'short')); ?>
        <?php $v = tlp_mk_videos(); ?>
        <?php echo $v['news'] ? tlp_card('Bản tin mới nhất', tlp_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo tlp_card($list['title'], tlp_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo tlp_intro('videos'); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

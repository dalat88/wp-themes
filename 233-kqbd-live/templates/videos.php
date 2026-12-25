<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array(KQL_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], kql_seo_text('videos', 'short')); ?>
        <?php $v = kql_mk_videos(); ?>
        <?php echo $v['news'] ? kql_card('Bản tin mới nhất', kql_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo kql_card($list['title'], kql_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo kql_intro('videos'); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

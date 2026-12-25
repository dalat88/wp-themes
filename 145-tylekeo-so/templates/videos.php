<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array(TLS_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], tls_seo_text('videos', 'short')); ?>
        <?php $v = tls_mk_videos(); ?>
        <?php echo $v['news'] ? tls_card('Bản tin mới nhất', tls_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo tls_card($list['title'], tls_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo tls_intro('videos'); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

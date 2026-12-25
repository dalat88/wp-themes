<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array(SKMW_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], skmw_seo_text('inplay', 'short')); ?>
        <section class="skmw-frame" data-inplay="0"><?php echo skmw_mk_inplay_html(); ?></section>
        <p class="skmw-quotes-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo skmw_intro('inplay'); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

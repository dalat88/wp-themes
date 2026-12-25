<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(array(array(KBH_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], kbh_seo_text('inplay', 'short')); ?>
        <section class="kbh-module" data-inplay="0"><?php echo kbh_mk_inplay_html(); ?></section>
        <p class="kbh-valuations-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo kbh_intro('inplay'); ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

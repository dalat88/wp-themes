<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array(TYL_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tyl_seo_text('inplay', 'short')); ?>
        <section class="tyl-frame" data-inplay="0"><?php echo tyl_mk_inplay_html(); ?></section>
        <p class="tyl-bazaar-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tyl_intro('inplay'); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

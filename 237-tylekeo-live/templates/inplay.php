<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array(TLL_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tll_seo_text('inplay', 'short')); ?>
        <section class="tll-slab" data-inplay="0"><?php echo tll_mk_inplay_html(); ?></section>
        <p class="tll-bazaar-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tll_intro('inplay'); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

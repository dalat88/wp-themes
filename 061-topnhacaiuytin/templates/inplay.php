<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array(TNU_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tnu_seo_text('inplay', 'short')); ?>
        <section class="tnu-shelf" data-inplay="0"><?php echo tnu_mk_inplay_html(); ?></section>
        <p class="tnu-bazaar-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tnu_intro('inplay'); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array(TLK_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tlk_seo_text('inplay', 'short')); ?>
        <section class="tlk-tray" data-inplay="0"><?php echo tlk_mk_inplay_html(); ?></section>
        <p class="tlk-figures-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tlk_intro('inplay'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

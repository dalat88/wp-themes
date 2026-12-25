<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array(UTBI_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], utbi_seo_text('inplay', 'short')); ?>
        <section class="utbi-compartment" data-inplay="0"><?php echo utbi_mk_inplay_html(); ?></section>
        <p class="utbi-figures-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo utbi_intro('inplay'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array(SKVD_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], skvd_seo_text('inplay', 'short')); ?>
        <section class="skvd-section" data-inplay="0"><?php echo skvd_mk_inplay_html(); ?></section>
        <p class="skvd-figures-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo skvd_intro('inplay'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

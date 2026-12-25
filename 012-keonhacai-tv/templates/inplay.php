<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array(KNT_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], knt_seo_text('inplay', 'short')); ?>
        <section class="knt-bay" data-inplay="0"><?php echo knt_mk_inplay_html(); ?></section>
        <p class="knt-tariff-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo knt_intro('inplay'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

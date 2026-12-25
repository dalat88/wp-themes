<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
get_header();
?>
<div class="tlh-envelope tlh-matrix">
    <div class="tlh-roll">
        <?php echo tlh_page_top(array(array(TLH_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tlh_seo_text('inplay', 'short')); ?>
        <section class="tlh-tray" data-inplay="0"><?php echo tlh_mk_inplay_html(); ?></section>
        <p class="tlh-tariff-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tlh_intro('inplay'); ?>
    </div>
    <aside class="tlh-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

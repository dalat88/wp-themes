<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array(UTTS_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], utts_seo_text('inplay', 'short')); ?>
        <section class="utts-slab" data-inplay="0"><?php echo utts_mk_inplay_html(); ?></section>
        <p class="utts-bazaar-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo utts_intro('inplay'); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array(TLN_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tln_seo_text('inplay', 'short')); ?>
        <section class="tln-tray" data-inplay="0"><?php echo tln_mk_inplay_html(); ?></section>
        <p class="tln-rates-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tln_intro('inplay'); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array(TSK_SEO_PAGES['inplay']['label'])), $ctx['h1'] ?? $ctx['title'], tsk_seo_text('inplay', 'short')); ?>
        <section class="tsk-bay" data-inplay="0"><?php echo tsk_mk_inplay_html(); ?></section>
        <p class="tsk-pricelist-note">Mũi tên so với giá ngay trước lần đổi gần nhất. Cột Trước trận là mức kèo lúc bóng chưa lăn. Chỉ để tham khảo, dành cho người từ 18 tuổi.</p>
        <?php echo tsk_intro('inplay'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

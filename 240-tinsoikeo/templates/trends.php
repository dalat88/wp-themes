<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array(TSK_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tsk_seo_text('trends', 'short')); ?>
        <section class="tsk-bay"><?php echo tsk_mk_trends_table(); ?></section>
        <div class="tsk-threat">
            <?php foreach (tsk_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tsk-bay"><header class="tsk-bay-crown"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tsk-bay-content"><ol class="tsk-leaders"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tsk_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tsk_intro('trends'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

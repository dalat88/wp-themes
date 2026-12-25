<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
get_header();
?>
<div class="ncu-outer ncu-mesh">
    <div class="ncu-listfeed">
        <?php echo ncu_page_top(array(array(NCU_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], ncu_seo_text('trends', 'short')); ?>
        <section class="ncu-pane"><?php echo ncu_mk_trends_table(); ?></section>
        <div class="ncu-threat">
            <?php foreach (ncu_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="ncu-pane"><header class="ncu-pane-crown"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="ncu-pane-inner"><ol class="ncu-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo ncu_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo ncu_intro('trends'); ?>
    </div>
    <aside class="ncu-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

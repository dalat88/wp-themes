<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array(TLK_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tlk_seo_text('trends', 'short')); ?>
        <section class="tlk-tray"><?php echo tlk_mk_trends_table(); ?></section>
        <div class="tlk-threat">
            <?php foreach (tlk_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tlk-tray"><header class="tlk-tray-masthead"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tlk-tray-middle"><ol class="tlk-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tlk_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tlk_intro('trends'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

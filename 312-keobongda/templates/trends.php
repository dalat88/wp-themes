<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
get_header();
?>
<div class="kbo-shellbox kbo-mesh">
    <div class="kbo-newsline">
        <?php echo kbo_page_top(array(array(KBO_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], kbo_seo_text('trends', 'short')); ?>
        <section class="kbo-unit"><?php echo kbo_mk_trends_table(); ?></section>
        <div class="kbo-threat">
            <?php foreach (kbo_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="kbo-unit"><header class="kbo-unit-masthead"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="kbo-unit-inner"><ol class="kbo-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo kbo_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo kbo_intro('trends'); ?>
    </div>
    <aside class="kbo-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

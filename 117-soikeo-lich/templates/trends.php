<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array(SKLI_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skli_seo_text('trends', 'short')); ?>
        <section class="skli-tray"><?php echo skli_mk_trends_table(); ?></section>
        <div class="skli-forwardplay">
            <?php foreach (skli_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skli-tray"><header class="skli-tray-header"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skli-tray-core"><ol class="skli-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skli_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skli_intro('trends'); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(array(array(UTRA_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utra_seo_text('trends', 'short')); ?>
        <section class="utra-block"><?php echo utra_mk_trends_table(); ?></section>
        <div class="utra-push">
            <?php foreach (utra_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utra-block"><header class="utra-block-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utra-block-core"><ol class="utra-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utra_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utra_intro('trends'); ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

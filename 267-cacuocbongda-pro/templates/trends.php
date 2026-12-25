<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
get_header();
?>
<div class="ccp-container ccp-mesh">
    <div class="ccp-flow">
        <?php echo ccp_page_top(array(array(CCP_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], ccp_seo_text('trends', 'short')); ?>
        <section class="ccp-tray"><?php echo ccp_mk_trends_table(); ?></section>
        <div class="ccp-push">
            <?php foreach (ccp_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="ccp-tray"><header class="ccp-tray-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="ccp-tray-middle"><ol class="ccp-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo ccp_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo ccp_intro('trends'); ?>
    </div>
    <aside class="ccp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

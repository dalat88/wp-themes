<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array(KNT_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], knt_seo_text('trends', 'short')); ?>
        <section class="knt-bay"><?php echo knt_mk_trends_table(); ?></section>
        <div class="knt-forwardplay">
            <?php foreach (knt_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="knt-bay"><header class="knt-bay-masthead"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="knt-bay-core"><ol class="knt-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo knt_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo knt_intro('trends'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

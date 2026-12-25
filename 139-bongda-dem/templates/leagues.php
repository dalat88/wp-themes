<?php
defined('ABSPATH') || exit;
$ctx = bzde_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzde-envelope">
    <?php echo bzde_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzde_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzde-compartment"><?php echo bzde_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzde-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bzde_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzde-tourneycard" href="<?php echo esc_url(bzde_league_url($f)); ?>">
                    <?php echo bzde_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzde_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

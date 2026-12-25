<?php
defined('ABSPATH') || exit;
$ctx = bzvi_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzvi-outer">
    <?php echo bzvi_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzvi_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzvi-tray"><?php echo bzvi_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzvi-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (bzvi_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzvi-compcard" href="<?php echo esc_url(bzvi_league_url($f)); ?>">
                    <?php echo bzvi_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzvi_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

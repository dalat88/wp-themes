<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tyl-container">
    <?php echo tyl_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tyl_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tyl-frame"><?php echo tyl_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tyl-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (tyl_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tyl-leaguetile" href="<?php echo esc_url(tyl_league_url($f)); ?>">
                    <?php echo tyl_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tyl_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

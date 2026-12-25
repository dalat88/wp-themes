<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="utgd-container">
    <?php echo utgd_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . utgd_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="utgd-slab"><?php echo utgd_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="utgd-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (utgd_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="utgd-divisioncard" href="<?php echo esc_url(utgd_league_url($f)); ?>">
                    <?php echo utgd_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo utgd_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

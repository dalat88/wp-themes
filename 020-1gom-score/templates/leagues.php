<?php
defined('ABSPATH') || exit;
$ctx = gosc_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gosc-envelope">
    <?php echo gosc_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gosc_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gosc-unit"><?php echo gosc_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gosc-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (gosc_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gosc-divisioncard" href="<?php echo esc_url(gosc_league_url($f)); ?>">
                    <?php echo gosc_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gosc_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knp-holder">
    <?php echo knp_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knp_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knp-section"><?php echo knp_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knp-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knp_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knp-divisioncard" href="<?php echo esc_url(knp_league_url($f)); ?>">
                    <?php echo knp_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knp_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

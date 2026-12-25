<?php
defined('ABSPATH') || exit;
$ctx = kf_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kf-frame">
    <?php echo kf_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kf_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kf-container"><?php echo kf_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kf-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kf_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kf-lgcard" href="<?php echo esc_url(kf_league_url($f)); ?>">
                    <?php echo kf_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kf_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

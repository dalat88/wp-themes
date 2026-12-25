<?php
defined('ABSPATH') || exit;
$ctx = bzke_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzke-container">
    <?php echo bzke_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzke_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzke-section"><?php echo bzke_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzke-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (bzke_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzke-tourneycard" href="<?php echo esc_url(bzke_league_url($f)); ?>">
                    <?php echo bzke_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzke_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

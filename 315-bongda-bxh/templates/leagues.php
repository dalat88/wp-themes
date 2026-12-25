<?php
defined('ABSPATH') || exit;
$ctx = bdbh_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdbh-outer">
    <?php echo bdbh_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdbh_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdbh-section"><?php echo bdbh_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdbh-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bdbh_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdbh-tourneycard" href="<?php echo esc_url(bdbh_league_url($f)); ?>">
                    <?php echo bdbh_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdbh_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

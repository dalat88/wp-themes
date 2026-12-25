<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tls-holder">
    <?php echo tls_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tls_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tls-tray"><?php echo tls_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tls-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (tls_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tls-cupcard" href="<?php echo esc_url(tls_league_url($f)); ?>">
                    <?php echo tls_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tls_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = bzar_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzar-envelope">
    <?php echo bzar_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzar_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzar-pane"><?php echo bzar_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzar-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bzar_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzar-compcard" href="<?php echo esc_url(bzar_league_url($f)); ?>">
                    <?php echo bzar_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzar_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

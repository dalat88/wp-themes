<?php
defined('ABSPATH') || exit;
$ctx = gost_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gost-outer">
    <?php echo gost_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gost_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gost-unit"><?php echo gost_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gost-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (gost_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gost-cupcard" href="<?php echo esc_url(gost_league_url($f)); ?>">
                    <?php echo gost_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gost_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

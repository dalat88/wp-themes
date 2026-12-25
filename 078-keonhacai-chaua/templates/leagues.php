<?php
defined('ABSPATH') || exit;
$ctx = knah_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knah-holder">
    <?php echo knah_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knah_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knah-shelf"><?php echo knah_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knah-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knah_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knah-tourneycard" href="<?php echo esc_url(knah_league_url($f)); ?>">
                    <?php echo knah_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knah_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

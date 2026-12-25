<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knl-shellbox">
    <?php echo knl_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knl_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knl-unit"><?php echo knl_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knl-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (knl_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knl-compcard" href="<?php echo esc_url(knl_league_url($f)); ?>">
                    <?php echo knl_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knl_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tlh-casing">
    <?php echo tlh_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tlh_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tlh-section"><?php echo tlh_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tlh-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (tlh_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tlh-leaguetile" href="<?php echo esc_url(tlh_league_url($f)); ?>">
                    <?php echo tlh_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tlh_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

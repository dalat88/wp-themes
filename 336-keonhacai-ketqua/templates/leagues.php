<?php
defined('ABSPATH') || exit;
$ctx = knkq_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knkq-envelope">
    <?php echo knkq_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knkq_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knkq-slab"><?php echo knkq_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knkq-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (knkq_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knkq-cupcard" href="<?php echo esc_url(knkq_league_url($f)); ?>">
                    <?php echo knkq_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knkq_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skvd_slug') === '';
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skvd_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skvd_seo_text('standings', 'short')); ?>
        <nav class="skvd-beads" aria-label="Giải nổi bật">
            <?php foreach (skvd_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skvd-lozenge' . ($active ? ' skvd-so-active' : '') . '" href="' . esc_url(skvd_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skvd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skvd-lozenge" aria-disabled="true">' . skvd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skvd-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skvd_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skvd-section-crown skvd-so-league">
                    <h2><?php echo skvd_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skvd-dropselect" action="<?php echo esc_url($is_index ? skvd_url('standings') : skvd_standings_url($data['league'])); ?>">
                            <label for="skvd-yearset">Mùa</label>
                            <select id="skvd-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKVD_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skvd-section-core"><?php echo skvd_tables($data['groups']); ?></div>
                <p class="skvd-section-basement"><a href="<?php echo esc_url(skvd_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skvd_intro('standings');
        }
        ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

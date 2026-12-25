<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('ncc_slug') === '';
get_header();
?>
<div class="ncc-holder ncc-matrix">
    <div class="ncc-roll">
        <?php echo ncc_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', ncc_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], ncc_seo_text('standings', 'short')); ?>
        <nav class="ncc-capsules" aria-label="Giải nổi bật">
            <?php foreach (ncc_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="ncc-bead' . ($active ? ' ncc-by-active' : '') . '" href="' . esc_url(ncc_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . ncc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="ncc-bead" aria-disabled="true">' . ncc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="ncc-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo ncc_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="ncc-block-heading ncc-by-league">
                    <h2><?php echo ncc_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="ncc-chooseone" action="<?php echo esc_url($is_index ? ncc_url('standings') : ncc_standings_url($data['league'])); ?>">
                            <label for="ncc-cycle">Mùa</label>
                            <select id="ncc-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(NCC_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="ncc-block-content"><?php echo ncc_tables($data['groups']); ?></div>
                <p class="ncc-block-tailend"><a href="<?php echo esc_url(ncc_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo ncc_intro('standings');
        }
        ?>
    </div>
    <aside class="ncc-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = bdso_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdso_slug') === '';
get_header();
?>
<div class="bdso-envelope bdso-lattice">
    <div class="bdso-roll">
        <?php echo bdso_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdso_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdso_seo_text('standings', 'short')); ?>
        <nav class="bdso-capsules" aria-label="Giải nổi bật">
            <?php foreach (bdso_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdso-bead' . ($active ? ' bdso-by-active' : '') . '" href="' . esc_url(bdso_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdso_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdso-bead" aria-disabled="true">' . bdso_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdso-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdso_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdso-section-frontline bdso-by-league">
                    <h2><?php echo bdso_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdso-chooseone" action="<?php echo esc_url($is_index ? bdso_url('standings') : bdso_standings_url($data['league'])); ?>">
                            <label for="bdso-annual">Mùa</label>
                            <select id="bdso-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDSO_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdso-section-content"><?php echo bdso_tables($data['groups']); ?></div>
                <p class="bdso-section-base"><a href="<?php echo esc_url(bdso_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdso_intro('standings');
        }
        ?>
    </div>
    <aside class="bdso-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

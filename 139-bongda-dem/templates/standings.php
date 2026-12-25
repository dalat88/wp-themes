<?php
defined('ABSPATH') || exit;
$ctx = bzde_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzde_slug') === '';
get_header();
?>
<div class="bzde-envelope bzde-lattice">
    <div class="bzde-listfeed">
        <?php echo bzde_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzde_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzde_seo_text('standings', 'short')); ?>
        <nav class="bzde-lozenges" aria-label="Giải nổi bật">
            <?php foreach (bzde_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzde-bead' . ($active ? ' bzde-so-active' : '') . '" href="' . esc_url(bzde_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzde_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzde-bead" aria-disabled="true">' . bzde_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzde-compartment">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzde_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzde-compartment-frontline bzde-so-league">
                    <h2><?php echo bzde_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzde-pickmenu" action="<?php echo esc_url($is_index ? bzde_url('standings') : bzde_standings_url($data['league'])); ?>">
                            <label for="bzde-cycle">Mùa</label>
                            <select id="bzde-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZDE_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzde-compartment-core"><?php echo bzde_tables($data['groups']); ?></div>
                <p class="bzde-compartment-plinth"><a href="<?php echo esc_url(bzde_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzde_intro('standings');
        }
        ?>
    </div>
    <aside class="bzde-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

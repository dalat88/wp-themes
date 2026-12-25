<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knp_slug') === '';
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knp_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knp_seo_text('standings', 'short')); ?>
        <nav class="knp-beads" aria-label="Giải nổi bật">
            <?php foreach (knp_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knp-roundtag' . ($active ? ' knp-has-active' : '') . '" href="' . esc_url(knp_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knp_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knp-roundtag" aria-disabled="true">' . knp_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knp-section">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knp_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knp-section-capline knp-has-league">
                    <h2><?php echo knp_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knp-chooseone" action="<?php echo esc_url($is_index ? knp_url('standings') : knp_standings_url($data['league'])); ?>">
                            <label for="knp-yearset">Mùa</label>
                            <select id="knp-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNP_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knp-section-content"><?php echo knp_tables($data['groups']); ?></div>
                <p class="knp-section-tailend"><a href="<?php echo esc_url(knp_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knp_intro('standings');
        }
        ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

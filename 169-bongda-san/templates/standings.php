<?php
defined('ABSPATH') || exit;
$ctx = bzsa_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bzsa_slug') === '';
get_header();
?>
<div class="bzsa-envelope bzsa-layout">
    <div class="bzsa-flow">
        <?php echo bzsa_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bzsa_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bzsa_seo_text('standings', 'short')); ?>
        <nav class="bzsa-lozenges" aria-label="Giải nổi bật">
            <?php foreach (bzsa_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bzsa-roundtag' . ($active ? ' bzsa-st-active' : '') . '" href="' . esc_url(bzsa_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bzsa_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bzsa-roundtag" aria-disabled="true">' . bzsa_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bzsa-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bzsa_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bzsa-block-masthead bzsa-st-league">
                    <h2><?php echo bzsa_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bzsa-optmenu" action="<?php echo esc_url($is_index ? bzsa_url('standings') : bzsa_standings_url($data['league'])); ?>">
                            <label for="bzsa-term">Mùa</label>
                            <select id="bzsa-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BZSA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bzsa-block-inner"><?php echo bzsa_tables($data['groups']); ?></div>
                <p class="bzsa-block-bottomline"><a href="<?php echo esc_url(bzsa_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bzsa_intro('standings');
        }
        ?>
    </div>
    <aside class="bzsa-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

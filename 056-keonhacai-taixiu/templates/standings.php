<?php
defined('ABSPATH') || exit;
$ctx = knou_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knou_slug') === '';
get_header();
?>
<div class="knou-container knou-mesh">
    <div class="knou-roll">
        <?php echo knou_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knou_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knou_seo_text('standings', 'short')); ?>
        <nav class="knou-capsules" aria-label="Giải nổi bật">
            <?php foreach (knou_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knou-oval' . ($active ? ' knou-at-active' : '') . '" href="' . esc_url(knou_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knou_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knou-oval" aria-disabled="true">' . knou_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knou-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knou_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knou-tray-frontline knou-at-league">
                    <h2><?php echo knou_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knou-pulldown" action="<?php echo esc_url($is_index ? knou_url('standings') : knou_standings_url($data['league'])); ?>">
                            <label for="knou-campaign">Mùa</label>
                            <select id="knou-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNOU_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knou-tray-content"><?php echo knou_tables($data['groups']); ?></div>
                <p class="knou-tray-base"><a href="<?php echo esc_url(knou_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knou_intro('standings');
        }
        ?>
    </div>
    <aside class="knou-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

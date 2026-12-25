<?php
defined('ABSPATH') || exit;
$ctx = knbd_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knbd_slug') === '';
get_header();
?>
<div class="knbd-envelope knbd-mesh">
    <div class="knbd-roll">
        <?php echo knbd_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knbd_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knbd_seo_text('standings', 'short')); ?>
        <nav class="knbd-roundtags" aria-label="Giải nổi bật">
            <?php foreach (knbd_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knbd-oval' . ($active ? ' knbd-has-active' : '') . '" href="' . esc_url(knbd_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knbd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knbd-oval" aria-disabled="true">' . knbd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knbd-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knbd_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knbd-module-crown knbd-has-league">
                    <h2><?php echo knbd_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knbd-pickmenu" action="<?php echo esc_url($is_index ? knbd_url('standings') : knbd_standings_url($data['league'])); ?>">
                            <label for="knbd-term">Mùa</label>
                            <select id="knbd-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNBD_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knbd-module-inner"><?php echo knbd_tables($data['groups']); ?></div>
                <p class="knbd-module-base"><a href="<?php echo esc_url(knbd_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knbd_intro('standings');
        }
        ?>
    </div>
    <aside class="knbd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

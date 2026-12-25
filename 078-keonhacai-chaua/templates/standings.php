<?php
defined('ABSPATH') || exit;
$ctx = knah_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knah_slug') === '';
get_header();
?>
<div class="knah-holder knah-matrix">
    <div class="knah-flow">
        <?php echo knah_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knah_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knah_seo_text('standings', 'short')); ?>
        <nav class="knah-beads" aria-label="Giải nổi bật">
            <?php foreach (knah_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knah-tablet' . ($active ? ' knah-st-active' : '') . '" href="' . esc_url(knah_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knah_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knah-tablet" aria-disabled="true">' . knah_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knah-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knah_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knah-shelf-frontline knah-st-league">
                    <h2><?php echo knah_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knah-optmenu" action="<?php echo esc_url($is_index ? knah_url('standings') : knah_standings_url($data['league'])); ?>">
                            <label for="knah-campaign">Mùa</label>
                            <select id="knah-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNAH_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knah-shelf-inner"><?php echo knah_tables($data['groups']); ?></div>
                <p class="knah-shelf-ending"><a href="<?php echo esc_url(knah_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knah_intro('standings');
        }
        ?>
    </div>
    <aside class="knah-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

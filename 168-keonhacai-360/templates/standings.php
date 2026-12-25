<?php
defined('ABSPATH') || exit;
$ctx = knts_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knts_slug') === '';
get_header();
?>
<div class="knts-outer knts-mesh">
    <div class="knts-flow">
        <?php echo knts_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knts_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knts_seo_text('standings', 'short')); ?>
        <nav class="knts-beads" aria-label="Giải nổi bật">
            <?php foreach (knts_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knts-tablet' . ($active ? ' knts-at-active' : '') . '" href="' . esc_url(knts_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knts_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knts-tablet" aria-disabled="true">' . knts_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knts-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knts_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knts-shelf-toprow knts-at-league">
                    <h2><?php echo knts_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knts-pickmenu" action="<?php echo esc_url($is_index ? knts_url('standings') : knts_standings_url($data['league'])); ?>">
                            <label for="knts-campaign">Mùa</label>
                            <select id="knts-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNTS_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knts-shelf-content"><?php echo knts_tables($data['groups']); ?></div>
                <p class="knts-shelf-tailend"><a href="<?php echo esc_url(knts_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knts_intro('standings');
        }
        ?>
    </div>
    <aside class="knts-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

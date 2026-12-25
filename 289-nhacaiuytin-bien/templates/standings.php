<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('utbi_slug') === '';
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', utbi_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], utbi_seo_text('standings', 'short')); ?>
        <nav class="utbi-capsules" aria-label="Giải nổi bật">
            <?php foreach (utbi_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="utbi-roundtag' . ($active ? ' utbi-as-active' : '') . '" href="' . esc_url(utbi_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . utbi_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="utbi-roundtag" aria-disabled="true">' . utbi_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="utbi-compartment">
            <?php if (is_wp_error($data)) : ?>
                <?php echo utbi_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="utbi-compartment-lintel utbi-as-league">
                    <h2><?php echo utbi_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="utbi-pickmenu" action="<?php echo esc_url($is_index ? utbi_url('standings') : utbi_standings_url($data['league'])); ?>">
                            <label for="utbi-campaign">Mùa</label>
                            <select id="utbi-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(UTBI_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="utbi-compartment-core"><?php echo utbi_tables($data['groups']); ?></div>
                <p class="utbi-compartment-bottomline"><a href="<?php echo esc_url(utbi_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo utbi_intro('standings');
        }
        ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = kzcn_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kzcn_slug') === '';
get_header();
?>
<div class="kzcn-envelope kzcn-mesh">
    <div class="kzcn-listfeed">
        <?php echo kzcn_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kzcn_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kzcn_seo_text('standings', 'short')); ?>
        <nav class="kzcn-beads" aria-label="Giải nổi bật">
            <?php foreach (kzcn_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kzcn-bead' . ($active ? ' kzcn-by-active' : '') . '" href="' . esc_url(kzcn_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kzcn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kzcn-bead" aria-disabled="true">' . kzcn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kzcn-compartment">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kzcn_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kzcn-compartment-heading kzcn-by-league">
                    <h2><?php echo kzcn_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kzcn-chooseone" action="<?php echo esc_url($is_index ? kzcn_url('standings') : kzcn_standings_url($data['league'])); ?>">
                            <label for="kzcn-annual">Mùa</label>
                            <select id="kzcn-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KZCN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kzcn-compartment-inner"><?php echo kzcn_tables($data['groups']); ?></div>
                <p class="kzcn-compartment-tailend"><a href="<?php echo esc_url(kzcn_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kzcn_intro('standings');
        }
        ?>
    </div>
    <aside class="kzcn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

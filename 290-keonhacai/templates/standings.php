<?php
defined('ABSPATH') || exit;
$ctx = knc_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knc_slug') === '';
get_header();
?>
<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knc_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knc_seo_text('standings', 'short')); ?>
        <nav class="knc-beads" aria-label="Giải nổi bật">
            <?php foreach (knc_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knc-oval' . ($active ? ' knc-may-active' : '') . '" href="' . esc_url(knc_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knc-oval" aria-disabled="true">' . knc_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knc-compartment">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knc_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knc-compartment-crown knc-may-league">
                    <h2><?php echo knc_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knc-selectbox" action="<?php echo esc_url($is_index ? knc_url('standings') : knc_standings_url($data['league'])); ?>">
                            <label for="knc-seasonbox">Mùa</label>
                            <select id="knc-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNC_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knc-compartment-content"><?php echo knc_tables($data['groups']); ?></div>
                <p class="knc-compartment-closing"><a href="<?php echo esc_url(knc_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knc_intro('standings');
        }
        ?>
    </div>
    <aside class="knc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = goxs_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('goxs_slug') === '';
get_header();
?>
<div class="goxs-shellbox goxs-mesh">
    <div class="goxs-flow">
        <?php echo goxs_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', goxs_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], goxs_seo_text('standings', 'short')); ?>
        <nav class="goxs-capsules" aria-label="Giải nổi bật">
            <?php foreach (goxs_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="goxs-bead' . ($active ? ' goxs-at-active' : '') . '" href="' . esc_url(goxs_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . goxs_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="goxs-bead" aria-disabled="true">' . goxs_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="goxs-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo goxs_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="goxs-slab-masthead goxs-at-league">
                    <h2><?php echo goxs_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="goxs-selectbox" action="<?php echo esc_url($is_index ? goxs_url('standings') : goxs_standings_url($data['league'])); ?>">
                            <label for="goxs-term">Mùa</label>
                            <select id="goxs-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOXS_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="goxs-slab-core"><?php echo goxs_tables($data['groups']); ?></div>
                <p class="goxs-slab-closing"><a href="<?php echo esc_url(goxs_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo goxs_intro('standings');
        }
        ?>
    </div>
    <aside class="goxs-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

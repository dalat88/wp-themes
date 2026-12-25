<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skts_slug') === '';
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skts_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skts_seo_text('standings', 'short')); ?>
        <nav class="skts-ovals" aria-label="Giải nổi bật">
            <?php foreach (skts_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skts-bead' . ($active ? ' skts-can-active' : '') . '" href="' . esc_url(skts_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skts_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skts-bead" aria-disabled="true">' . skts_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skts-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skts_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skts-slab-frontline skts-can-league">
                    <h2><?php echo skts_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skts-dropselect" action="<?php echo esc_url($is_index ? skts_url('standings') : skts_standings_url($data['league'])); ?>">
                            <label for="skts-seasonbox">Mùa</label>
                            <select id="skts-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKTS_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skts-slab-content"><?php echo skts_tables($data['groups']); ?></div>
                <p class="skts-slab-ending"><a href="<?php echo esc_url(skts_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skts_intro('standings');
        }
        ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

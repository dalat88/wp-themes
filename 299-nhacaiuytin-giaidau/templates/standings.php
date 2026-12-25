<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('utgd_slug') === '';
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', utgd_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], utgd_seo_text('standings', 'short')); ?>
        <nav class="utgd-ovals" aria-label="Giải nổi bật">
            <?php foreach (utgd_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="utgd-bead' . ($active ? ' utgd-sta-active' : '') . '" href="' . esc_url(utgd_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . utgd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="utgd-bead" aria-disabled="true">' . utgd_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="utgd-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo utgd_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="utgd-slab-capline utgd-sta-league">
                    <h2><?php echo utgd_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="utgd-dropselect" action="<?php echo esc_url($is_index ? utgd_url('standings') : utgd_standings_url($data['league'])); ?>">
                            <label for="utgd-campaign">Mùa</label>
                            <select id="utgd-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(UTGD_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="utgd-slab-middle"><?php echo utgd_tables($data['groups']); ?></div>
                <p class="utgd-slab-ending"><a href="<?php echo esc_url(utgd_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo utgd_intro('standings');
        }
        ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

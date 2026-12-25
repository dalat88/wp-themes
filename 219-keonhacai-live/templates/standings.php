<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knl_slug') === '';
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knl_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knl_seo_text('standings', 'short')); ?>
        <nav class="knl-capsules" aria-label="Giải nổi bật">
            <?php foreach (knl_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knl-bead' . ($active ? ' knl-as-active' : '') . '" href="' . esc_url(knl_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knl-bead" aria-disabled="true">' . knl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knl-unit">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knl_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knl-unit-heading knl-as-league">
                    <h2><?php echo knl_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knl-chooseone" action="<?php echo esc_url($is_index ? knl_url('standings') : knl_standings_url($data['league'])); ?>">
                            <label for="knl-cycle">Mùa</label>
                            <select id="knl-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNL_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knl-unit-content"><?php echo knl_tables($data['groups']); ?></div>
                <p class="knl-unit-underside"><a href="<?php echo esc_url(knl_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knl_intro('standings');
        }
        ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

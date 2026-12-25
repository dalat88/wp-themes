<?php
defined('ABSPATH') || exit;
$ctx = gl_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gl_slug') === '';
get_header();
?>
<div class="gl-holder gl-mesh">
    <div class="gl-channel">
        <?php echo gl_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gl_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gl_seo_text('standings', 'short')); ?>
        <nav class="gl-beads" aria-label="Giải nổi bật">
            <?php foreach (gl_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gl-capsule' . ($active ? ' gl-can-active' : '') . '" href="' . esc_url(gl_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gl-capsule" aria-disabled="true">' . gl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gl-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gl_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gl-module-frontline gl-can-league">
                    <h2><?php echo gl_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gl-pickmenu" action="<?php echo esc_url($is_index ? gl_url('standings') : gl_standings_url($data['league'])); ?>">
                            <label for="gl-campaign">Mùa</label>
                            <select id="gl-campaign" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GL_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gl-module-bulk"><?php echo gl_tables($data['groups']); ?></div>
                <p class="gl-module-bottomline"><a href="<?php echo esc_url(gl_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gl_intro('standings');
        }
        ?>
    </div>
    <aside class="gl-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = gom_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('gom_slug') === '';
get_header();
?>
<div class="gom-outer gom-matrix">
    <div class="gom-listfeed">
        <?php echo gom_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', gom_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], gom_seo_text('standings', 'short')); ?>
        <nav class="gom-ovals" aria-label="Giải nổi bật">
            <?php foreach (gom_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="gom-lozenge' . ($active ? ' gom-as-active' : '') . '" href="' . esc_url(gom_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . gom_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="gom-lozenge" aria-disabled="true">' . gom_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="gom-module">
            <?php if (is_wp_error($data)) : ?>
                <?php echo gom_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="gom-module-caption gom-as-league">
                    <h2><?php echo gom_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="gom-dropselect" action="<?php echo esc_url($is_index ? gom_url('standings') : gom_standings_url($data['league'])); ?>">
                            <label for="gom-yearset">Mùa</label>
                            <select id="gom-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(GOM_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="gom-module-middle"><?php echo gom_tables($data['groups']); ?></div>
                <p class="gom-module-closing"><a href="<?php echo esc_url(gom_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo gom_intro('standings');
        }
        ?>
    </div>
    <aside class="gom-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

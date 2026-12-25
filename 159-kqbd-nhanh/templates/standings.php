<?php
defined('ABSPATH') || exit;
$ctx = kzna_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kzna_slug') === '';
get_header();
?>
<div class="kzna-container kzna-lattice">
    <div class="kzna-flow">
        <?php echo kzna_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kzna_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kzna_seo_text('standings', 'short')); ?>
        <nav class="kzna-ovals" aria-label="Giải nổi bật">
            <?php foreach (kzna_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kzna-tablet' . ($active ? ' kzna-st-active' : '') . '" href="' . esc_url(kzna_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kzna_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kzna-tablet" aria-disabled="true">' . kzna_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kzna-shelf">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kzna_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kzna-shelf-upperbar kzna-st-league">
                    <h2><?php echo kzna_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kzna-pulldown" action="<?php echo esc_url($is_index ? kzna_url('standings') : kzna_standings_url($data['league'])); ?>">
                            <label for="kzna-cycle">Mùa</label>
                            <select id="kzna-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KZNA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kzna-shelf-core"><?php echo kzna_tables($data['groups']); ?></div>
                <p class="kzna-shelf-bottomline"><a href="<?php echo esc_url(kzna_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kzna_intro('standings');
        }
        ?>
    </div>
    <aside class="kzna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

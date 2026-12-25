<?php
defined('ABSPATH') || exit;
$ctx = kzsa_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kzsa_slug') === '';
get_header();
?>
<div class="kzsa-envelope kzsa-lattice">
    <div class="kzsa-listfeed">
        <?php echo kzsa_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kzsa_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kzsa_seo_text('standings', 'short')); ?>
        <nav class="kzsa-roundtags" aria-label="Giải nổi bật">
            <?php foreach (kzsa_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kzsa-lozenge' . ($active ? ' kzsa-so-active' : '') . '" href="' . esc_url(kzsa_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kzsa_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kzsa-lozenge" aria-disabled="true">' . kzsa_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kzsa-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kzsa_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kzsa-block-titlebar kzsa-so-league">
                    <h2><?php echo kzsa_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kzsa-dropselect" action="<?php echo esc_url($is_index ? kzsa_url('standings') : kzsa_standings_url($data['league'])); ?>">
                            <label for="kzsa-annual">Mùa</label>
                            <select id="kzsa-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KZSA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kzsa-block-core"><?php echo kzsa_tables($data['groups']); ?></div>
                <p class="kzsa-block-closing"><a href="<?php echo esc_url(kzsa_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kzsa_intro('standings');
        }
        ?>
    </div>
    <aside class="kzsa-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

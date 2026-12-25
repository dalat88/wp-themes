<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('utli_slug') === '';
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', utli_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], utli_seo_text('standings', 'short')); ?>
        <nav class="utli-roundtags" aria-label="Giải nổi bật">
            <?php foreach (utli_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="utli-oval' . ($active ? ' utli-may-active' : '') . '" href="' . esc_url(utli_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . utli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="utli-oval" aria-disabled="true">' . utli_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="utli-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo utli_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="utli-slab-frontline utli-may-league">
                    <h2><?php echo utli_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="utli-optmenu" action="<?php echo esc_url($is_index ? utli_url('standings') : utli_standings_url($data['league'])); ?>">
                            <label for="utli-yearset">Mùa</label>
                            <select id="utli-yearset" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(UTLI_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="utli-slab-core"><?php echo utli_tables($data['groups']); ?></div>
                <p class="utli-slab-plinth"><a href="<?php echo esc_url(utli_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo utli_intro('standings');
        }
        ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = bdhn_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdhn_slug') === '';
get_header();
?>
<div class="bdhn-shellbox bdhn-matrix">
    <div class="bdhn-newsline">
        <?php echo bdhn_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdhn_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdhn_seo_text('standings', 'short')); ?>
        <nav class="bdhn-roundtags" aria-label="Giải nổi bật">
            <?php foreach (bdhn_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdhn-oval' . ($active ? ' bdhn-at-active' : '') . '" href="' . esc_url(bdhn_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdhn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdhn-oval" aria-disabled="true">' . bdhn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdhn-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdhn_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdhn-sheet-header bdhn-at-league">
                    <h2><?php echo bdhn_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdhn-dropselect" action="<?php echo esc_url($is_index ? bdhn_url('standings') : bdhn_standings_url($data['league'])); ?>">
                            <label for="bdhn-term">Mùa</label>
                            <select id="bdhn-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDHN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdhn-sheet-core"><?php echo bdhn_tables($data['groups']); ?></div>
                <p class="bdhn-sheet-basement"><a href="<?php echo esc_url(bdhn_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdhn_intro('standings');
        }
        ?>
    </div>
    <aside class="bdhn-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

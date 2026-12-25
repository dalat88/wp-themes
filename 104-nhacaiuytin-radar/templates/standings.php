<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('utra_slug') === '';
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', utra_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], utra_seo_text('standings', 'short')); ?>
        <nav class="utra-roundtags" aria-label="Giải nổi bật">
            <?php foreach (utra_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="utra-roundtag' . ($active ? ' utra-when-active' : '') . '" href="' . esc_url(utra_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . utra_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="utra-roundtag" aria-disabled="true">' . utra_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="utra-block">
            <?php if (is_wp_error($data)) : ?>
                <?php echo utra_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="utra-block-lintel utra-when-league">
                    <h2><?php echo utra_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="utra-pickmenu" action="<?php echo esc_url($is_index ? utra_url('standings') : utra_standings_url($data['league'])); ?>">
                            <label for="utra-cycle">Mùa</label>
                            <select id="utra-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(UTRA_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="utra-block-core"><?php echo utra_tables($data['groups']); ?></div>
                <p class="utra-block-ending"><a href="<?php echo esc_url(utra_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo utra_intro('standings');
        }
        ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

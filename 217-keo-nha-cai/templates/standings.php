<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('knk_slug') === '';
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', knk_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], knk_seo_text('standings', 'short')); ?>
        <nav class="knk-ovals" aria-label="Giải nổi bật">
            <?php foreach (knk_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="knk-bead' . ($active ? ' knk-so-active' : '') . '" href="' . esc_url(knk_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . knk_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="knk-bead" aria-disabled="true">' . knk_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="knk-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo knk_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="knk-sheet-lintel knk-so-league">
                    <h2><?php echo knk_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="knk-pickmenu" action="<?php echo esc_url($is_index ? knk_url('standings') : knk_standings_url($data['league'])); ?>">
                            <label for="knk-annual">Mùa</label>
                            <select id="knk-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KNK_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="knk-sheet-middle"><?php echo knk_tables($data['groups']); ?></div>
                <p class="knk-sheet-basement"><a href="<?php echo esc_url(knk_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo knk_intro('standings');
        }
        ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

<?php
defined('ABSPATH') || exit;
$ctx = ft_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('ft_slug') === '';
get_header();
?>
<div class="ft-casing ft-mesh">
    <div class="ft-listfeed">
        <?php echo ft_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', ft_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], ft_seo_text('standings', 'short')); ?>
        <nav class="ft-lozenges" aria-label="Giải nổi bật">
            <?php foreach (ft_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="ft-capsule' . ($active ? ' ft-may-active' : '') . '" href="' . esc_url(ft_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . ft_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="ft-capsule" aria-disabled="true">' . ft_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="ft-sheet">
            <?php if (is_wp_error($data)) : ?>
                <?php echo ft_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="ft-sheet-masthead ft-may-league">
                    <h2><?php echo ft_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="ft-pickmenu" action="<?php echo esc_url($is_index ? ft_url('standings') : ft_standings_url($data['league'])); ?>">
                            <label for="ft-term">Mùa</label>
                            <select id="ft-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(FT_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="ft-sheet-content"><?php echo ft_tables($data['groups']); ?></div>
                <p class="ft-sheet-sole"><a href="<?php echo esc_url(ft_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo ft_intro('standings');
        }
        ?>
    </div>
    <aside class="ft-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

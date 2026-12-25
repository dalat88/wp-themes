<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('kbl_slug') === '';
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', kbl_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], kbl_seo_text('standings', 'short')); ?>
        <nav class="kbl-lozenges" aria-label="Giải nổi bật">
            <?php foreach (kbl_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="kbl-oval' . ($active ? ' kbl-so-active' : '') . '" href="' . esc_url(kbl_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . kbl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="kbl-oval" aria-disabled="true">' . kbl_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="kbl-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo kbl_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="kbl-tray-heading kbl-so-league">
                    <h2><?php echo kbl_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="kbl-pulldown" action="<?php echo esc_url($is_index ? kbl_url('standings') : kbl_standings_url($data['league'])); ?>">
                            <label for="kbl-term">Mùa</label>
                            <select id="kbl-term" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(KBL_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="kbl-tray-core"><?php echo kbl_tables($data['groups']); ?></div>
                <p class="kbl-tray-plinth"><a href="<?php echo esc_url(kbl_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo kbl_intro('standings');
        }
        ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

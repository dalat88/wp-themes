<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('tln_slug') === '';
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', tln_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], tln_seo_text('standings', 'short')); ?>
        <nav class="tln-capsules" aria-label="Giải nổi bật">
            <?php foreach (tln_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="tln-roundtag' . ($active ? ' tln-so-active' : '') . '" href="' . esc_url(tln_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . tln_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="tln-roundtag" aria-disabled="true">' . tln_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="tln-tray">
            <?php if (is_wp_error($data)) : ?>
                <?php echo tln_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="tln-tray-heading tln-so-league">
                    <h2><?php echo tln_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="tln-optmenu" action="<?php echo esc_url($is_index ? tln_url('standings') : tln_standings_url($data['league'])); ?>">
                            <label for="tln-cycle">Mùa</label>
                            <select id="tln-cycle" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(TLN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="tln-tray-content"><?php echo tln_tables($data['groups']); ?></div>
                <p class="tln-tray-underside"><a href="<?php echo esc_url(tln_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo tln_intro('standings');
        }
        ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

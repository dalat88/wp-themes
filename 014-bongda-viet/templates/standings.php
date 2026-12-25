<?php
defined('ABSPATH') || exit;
$ctx = bdvn_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('bdvn_slug') === '';
get_header();
?>
<div class="bdvn-shellbox bdvn-lattice">
    <div class="bdvn-newsline">
        <?php echo bdvn_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', bdvn_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], bdvn_seo_text('standings', 'short')); ?>
        <nav class="bdvn-roundtags" aria-label="Giải nổi bật">
            <?php foreach (bdvn_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="bdvn-lozenge' . ($active ? ' bdvn-has-active' : '') . '" href="' . esc_url(bdvn_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . bdvn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="bdvn-lozenge" aria-disabled="true">' . bdvn_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="bdvn-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo bdvn_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="bdvn-slab-capline bdvn-has-league">
                    <h2><?php echo bdvn_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="bdvn-selectbox" action="<?php echo esc_url($is_index ? bdvn_url('standings') : bdvn_standings_url($data['league'])); ?>">
                            <label for="bdvn-seasonbox">Mùa</label>
                            <select id="bdvn-seasonbox" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(BDVN_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="bdvn-slab-content"><?php echo bdvn_tables($data['groups']); ?></div>
                <p class="bdvn-slab-bottomline"><a href="<?php echo esc_url(bdvn_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo bdvn_intro('standings');
        }
        ?>
    </div>
    <aside class="bdvn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

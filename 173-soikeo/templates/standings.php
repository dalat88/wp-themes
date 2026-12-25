<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
$data = $ctx['data'];
$league = $ctx['league'] ?? null;
$is_index = get_query_var('skb_slug') === '';
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top($is_index ? array(array('Bảng xếp hạng')) : array(array('Bảng xếp hạng', skb_url('standings')), array($league['name'])), $is_index ? 'Bảng xếp hạng bóng đá' : 'Bảng xếp hạng ' . $league['name'], skb_seo_text('standings', 'short')); ?>
        <nav class="skb-roundtags" aria-label="Giải nổi bật">
            <?php foreach (skb_featured() as $id => $l) :
                $has = isset($ctx['map'][$id]);
                $active = $league && $league['id'] === $id;
                echo $has
                    ? '<a class="skb-tablet' . ($active ? ' skb-as-active' : '') . '" href="' . esc_url(skb_standings_url($l)) . '"' . ($active ? ' aria-current="page"' : '') . '>' . skb_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</a>'
                    : '<span class="skb-tablet" aria-disabled="true">' . skb_img('leagues', $id, 'Logo ' . $l['name'], 20) . esc_html($l['name']) . '</span>';
            endforeach; ?>
        </nav>
        <section class="skb-slab">
            <?php if (is_wp_error($data)) : ?>
                <?php echo skb_empty($data->get_error_message()); ?>
            <?php else : ?>
                <header class="skb-slab-heading skb-as-league">
                    <h2><?php echo skb_img('leagues', $data['league']['logo'], 'Logo ' . $data['league']['name'], 32) . esc_html($data['league']['name']); ?></h2>
                    <?php if (count($data['seasons']) > 1) : ?>
                        <form method="get" class="skb-pulldown" action="<?php echo esc_url($is_index ? skb_url('standings') : skb_standings_url($data['league'])); ?>">
                            <label for="skb-annual">Mùa</label>
                            <select id="skb-annual" name="mua" data-autosubmit>
                                <?php foreach ($data['seasons'] as $s) : ?>
                                    <option value="<?php echo (int) $s; ?>"<?php selected($s, $data['season']); ?>><?php echo esc_html(SKB_API::season((int) $data['league']['id'], (int) $s, (int) $data['seasons'][0])); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit">Xem</button></noscript>
                        </form>
                    <?php endif; ?>
                </header>
                <div class="skb-slab-middle"><?php echo skb_tables($data['groups']); ?></div>
                <p class="skb-slab-tailend"><a href="<?php echo esc_url(skb_league_url($data['league'])); ?>">Lịch thi đấu, kết quả <?php echo esc_html($data['league']['name']); ?> →</a></p>
            <?php endif; ?>
        </section>
        <?php
        if ($is_index) {
            get_template_part('parts/directory', null, array('leagues' => $ctx['map'], 'link' => 'standings', 'title' => 'BXH theo quốc gia'));
            echo skb_intro('standings');
        }
        ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();

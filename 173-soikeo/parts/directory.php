<?php
defined('ABSPATH') || exit;
$skb_link = ($args['link'] ?? 'league') === 'standings' ? 'skb_standings_url' : 'skb_league_url';
$skb_groups = skb_by_country($args['leagues'] ?? array());
if (!$skb_groups) {
    return;
}
?>
<section class="skb-slab skb-worldmap" data-directory>
    <header class="skb-slab-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skb-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skb_icon('search'); ?>
            <input type="search" id="skb-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skb-slab-middle skb-worldmap-groups">
        <?php foreach ($skb_groups as $g) : ?>
            <details class="skb-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skb_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skb_link($l)); ?>"><?php echo skb_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skb-worldmap-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skb-nationbox" data-cpop aria-labelledby="skb-ctrypop-title">
        <header class="skb-nationbox-heading">
            <span class="skb-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="skb-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skb-nationbox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skb-nationbox-lineup" data-cpop-list></ul>
    </dialog>
</section>

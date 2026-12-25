<?php
defined('ABSPATH') || exit;
$goxs_link = ($args['link'] ?? 'league') === 'standings' ? 'goxs_standings_url' : 'goxs_league_url';
$goxs_groups = goxs_by_country($args['leagues'] ?? array());
if (!$goxs_groups) {
    return;
}
?>
<section class="goxs-slab goxs-worldlist" data-directory>
    <header class="goxs-slab-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="goxs-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo goxs_icon('search'); ?>
            <input type="search" id="goxs-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="goxs-slab-core goxs-worldlist-groups">
        <?php foreach ($goxs_groups as $g) : ?>
            <details class="goxs-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo goxs_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($goxs_link($l)); ?>"><?php echo goxs_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="goxs-worldlist-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="goxs-nationbox" data-cpop aria-labelledby="goxs-ctrypop-title">
        <header class="goxs-nationbox-masthead">
            <span class="goxs-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="goxs-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="goxs-nationbox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="goxs-nationbox-items" data-cpop-list></ul>
    </dialog>
</section>

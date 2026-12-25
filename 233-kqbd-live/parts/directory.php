<?php
defined('ABSPATH') || exit;
$kql_link = ($args['link'] ?? 'league') === 'standings' ? 'kql_standings_url' : 'kql_league_url';
$kql_groups = kql_by_country($args['leagues'] ?? array());
if (!$kql_groups) {
    return;
}
?>
<section class="kql-slab kql-globe" data-directory>
    <header class="kql-slab-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kql-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kql_icon('search'); ?>
            <input type="search" id="kql-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kql-slab-middle kql-globe-groups">
        <?php foreach ($kql_groups as $g) : ?>
            <details class="kql-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kql_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kql_link($l)); ?>"><?php echo kql_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kql-globe-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kql-nationbox" data-cpop aria-labelledby="kql-ctrypop-title">
        <header class="kql-nationbox-heading">
            <span class="kql-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="kql-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kql-nationbox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kql-nationbox-catalog" data-cpop-list></ul>
    </dialog>
</section>

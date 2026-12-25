<?php
defined('ABSPATH') || exit;
$ncp_link = ($args['link'] ?? 'league') === 'standings' ? 'ncp_standings_url' : 'ncp_league_url';
$ncp_groups = ncp_by_country($args['leagues'] ?? array());
if (!$ncp_groups) {
    return;
}
?>
<section class="ncp-pane ncp-worldmap" data-directory>
    <header class="ncp-pane-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ncp-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ncp_icon('search'); ?>
            <input type="search" id="ncp-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ncp-pane-inner ncp-worldmap-groups">
        <?php foreach ($ncp_groups as $g) : ?>
            <details class="ncp-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ncp_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ncp_link($l)); ?>"><?php echo ncp_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ncp-worldmap-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ncp-nationbox" data-cpop aria-labelledby="ncp-ctrypop-title">
        <header class="ncp-nationbox-lintel">
            <span class="ncp-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="ncp-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ncp-nationbox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ncp-nationbox-items" data-cpop-list></ul>
    </dialog>
</section>

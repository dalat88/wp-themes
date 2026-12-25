<?php
defined('ABSPATH') || exit;
$ccp_link = ($args['link'] ?? 'league') === 'standings' ? 'ccp_standings_url' : 'ccp_league_url';
$ccp_groups = ccp_by_country($args['leagues'] ?? array());
if (!$ccp_groups) {
    return;
}
?>
<section class="ccp-section ccp-nations" data-directory>
    <header class="ccp-section-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="ccp-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo ccp_icon('search'); ?>
            <input type="search" id="ccp-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="ccp-section-content ccp-nations-groups">
        <?php foreach ($ccp_groups as $g) : ?>
            <details class="ccp-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo ccp_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($ccp_link($l)); ?>"><?php echo ccp_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="ccp-nations-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="ccp-regionpop" data-cpop aria-labelledby="ccp-ctrypop-title">
        <header class="ccp-regionpop-lintel">
            <span class="ccp-regionpop-ensign" data-cpop-flag></span>
            <div><h3 id="ccp-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="ccp-regionpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="ccp-regionpop-series" data-cpop-list></ul>
    </dialog>
</section>

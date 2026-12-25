<?php
defined('ABSPATH') || exit;
$tln_link = ($args['link'] ?? 'league') === 'standings' ? 'tln_standings_url' : 'tln_league_url';
$tln_groups = tln_by_country($args['leagues'] ?? array());
if (!$tln_groups) {
    return;
}
?>
<section class="tln-tray tln-worldlist" data-directory>
    <header class="tln-tray-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tln-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tln_icon('search'); ?>
            <input type="search" id="tln-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tln-tray-content tln-worldlist-groups">
        <?php foreach ($tln_groups as $g) : ?>
            <details class="tln-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tln_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tln_link($l)); ?>"><?php echo tln_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tln-worldlist-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tln-regionpop" data-cpop aria-labelledby="tln-ctrypop-title">
        <header class="tln-regionpop-heading">
            <span class="tln-regionpop-pennant" data-cpop-flag></span>
            <div><h3 id="tln-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tln-regionpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tln-regionpop-stack" data-cpop-list></ul>
    </dialog>
</section>

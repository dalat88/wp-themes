<?php
defined('ABSPATH') || exit;
$kzho_link = ($args['link'] ?? 'league') === 'standings' ? 'kzho_standings_url' : 'kzho_league_url';
$kzho_groups = kzho_by_country($args['leagues'] ?? array());
if (!$kzho_groups) {
    return;
}
?>
<section class="kzho-pane kzho-countries" data-directory>
    <header class="kzho-pane-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzho-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzho_icon('search'); ?>
            <input type="search" id="kzho-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzho-pane-middle kzho-countries-groups">
        <?php foreach ($kzho_groups as $g) : ?>
            <details class="kzho-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzho_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzho_link($l)); ?>"><?php echo kzho_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzho-countries-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzho-regionpop" data-cpop aria-labelledby="kzho-ctrypop-title">
        <header class="kzho-regionpop-upperbar">
            <span class="kzho-regionpop-nationflag" data-cpop-flag></span>
            <div><h3 id="kzho-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzho-regionpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzho-regionpop-items" data-cpop-list></ul>
    </dialog>
</section>

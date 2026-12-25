<?php
defined('ABSPATH') || exit;
$kzna_link = ($args['link'] ?? 'league') === 'standings' ? 'kzna_standings_url' : 'kzna_league_url';
$kzna_groups = kzna_by_country($args['leagues'] ?? array());
if (!$kzna_groups) {
    return;
}
?>
<section class="kzna-shelf kzna-worldmap" data-directory>
    <header class="kzna-shelf-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzna-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzna_icon('search'); ?>
            <input type="search" id="kzna-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzna-shelf-core kzna-worldmap-groups">
        <?php foreach ($kzna_groups as $g) : ?>
            <details class="kzna-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzna_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzna_link($l)); ?>"><?php echo kzna_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzna-worldmap-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzna-regionpop" data-cpop aria-labelledby="kzna-ctrypop-title">
        <header class="kzna-regionpop-upperbar">
            <span class="kzna-regionpop-flagpic" data-cpop-flag></span>
            <div><h3 id="kzna-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzna-regionpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzna-regionpop-lineup" data-cpop-list></ul>
    </dialog>
</section>

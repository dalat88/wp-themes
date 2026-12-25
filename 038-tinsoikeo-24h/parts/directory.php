<?php
defined('ABSPATH') || exit;
$tsh_link = ($args['link'] ?? 'league') === 'standings' ? 'tsh_standings_url' : 'tsh_league_url';
$tsh_groups = tsh_by_country($args['leagues'] ?? array());
if (!$tsh_groups) {
    return;
}
?>
<section class="tsh-compartment tsh-worldlist" data-directory>
    <header class="tsh-compartment-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tsh-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tsh_icon('search'); ?>
            <input type="search" id="tsh-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tsh-compartment-bulk tsh-worldlist-groups">
        <?php foreach ($tsh_groups as $g) : ?>
            <details class="tsh-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tsh_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tsh_link($l)); ?>"><?php echo tsh_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tsh-worldlist-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tsh-landpop" data-cpop aria-labelledby="tsh-ctrypop-title">
        <header class="tsh-landpop-titlebar">
            <span class="tsh-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="tsh-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tsh-landpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tsh-landpop-lineup" data-cpop-list></ul>
    </dialog>
</section>

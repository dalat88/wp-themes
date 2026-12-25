<?php
defined('ABSPATH') || exit;
$utts_link = ($args['link'] ?? 'league') === 'standings' ? 'utts_standings_url' : 'utts_league_url';
$utts_groups = utts_by_country($args['leagues'] ?? array());
if (!$utts_groups) {
    return;
}
?>
<section class="utts-slab utts-worldlist" data-directory>
    <header class="utts-slab-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utts-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utts_icon('search'); ?>
            <input type="search" id="utts-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utts-slab-core utts-worldlist-groups">
        <?php foreach ($utts_groups as $g) : ?>
            <details class="utts-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utts_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utts_link($l)); ?>"><?php echo utts_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utts-worldlist-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utts-nationbox" data-cpop aria-labelledby="utts-ctrypop-title">
        <header class="utts-nationbox-lintel">
            <span class="utts-nationbox-flagpic" data-cpop-flag></span>
            <div><h3 id="utts-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utts-nationbox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utts-nationbox-roster" data-cpop-list></ul>
    </dialog>
</section>

<?php
defined('ABSPATH') || exit;
$skkq_link = ($args['link'] ?? 'league') === 'standings' ? 'skkq_standings_url' : 'skkq_league_url';
$skkq_groups = skkq_by_country($args['leagues'] ?? array());
if (!$skkq_groups) {
    return;
}
?>
<section class="skkq-slab skkq-worldlist" data-directory>
    <header class="skkq-slab-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skkq-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skkq_icon('search'); ?>
            <input type="search" id="skkq-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skkq-slab-core skkq-worldlist-groups">
        <?php foreach ($skkq_groups as $g) : ?>
            <details class="skkq-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skkq_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skkq_link($l)); ?>"><?php echo skkq_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skkq-worldlist-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skkq-nationbox" data-cpop aria-labelledby="skkq-ctrypop-title">
        <header class="skkq-nationbox-masthead">
            <span class="skkq-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="skkq-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skkq-nationbox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skkq-nationbox-series" data-cpop-list></ul>
    </dialog>
</section>

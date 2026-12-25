<?php
defined( 'ABSPATH' ) || exit;

function ckli_tileset( $list, $limit=6, $empty='Chưa có trận phù hợp.' ) {
    if (!$list) {
        echo '<p class="ckli-quiet">'.esc_html($empty).'</p>';
        return;
    }
    foreach (array_slice($list,0,$limit) as $m) {
        echo '<a class="ckli-ticket" data-mid="'.(int)$m['id'].'" href="'.esc_url(ckli_url_match($m)).'">';
        echo '<span class="ckli-strip">'.esc_html($m['league']['name']).ckli_status_badge($m,true).'</span>';
        foreach (['home'=>'gh','away'=>'ga'] as $team=>$goals) {
            $t=$m[$team];
            echo '<span class="ckli-rival">'.ckli_img($t['logo'],$t['name'],'ckli-tl',26).'<strong>'.esc_html($t['name']).'</strong><b '.($team==='home'?'data-sh':'data-sa').'>'.(ckli_has_score($m)?(int)$m[$goals]:'').'</b></span>';
        }
        echo '</a>';
    }
}

function ckli_headline_game( $m ) {
    if (!$m) {
        echo '<p class="ckli-quiet">Chưa có dữ liệu trận đấu.</p>';
        return;
    }
    ?>
    <a class="ckli-pitch" href="<?php echo esc_url(ckli_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>">
        <div class="ckli-strip"><?php echo esc_html($m['league']['name']); ?> · <?php echo esc_html(ckli_date_label($m['date'],true)); ?></div>
        <div class="ckli-faceoff">
            <?php foreach (['home','away'] as $team) : ?>
                <?php if ('away'===$team) : ?>
                    <div class="ckli-points"><strong><b data-sh><?php echo ckli_has_score($m)?(int)$m['gh']:''; ?></b><i><?php echo ckli_has_score($m)?'–':'VS'; ?></i><b data-sa><?php echo ckli_has_score($m)?(int)$m['ga']:''; ?></b></strong><?php echo ckli_status_badge($m); ?></div>
                <?php endif; ?>
                <div class="ckli-squad"><?php echo ckli_img($m[$team]['logo'],$m[$team]['name'],'ckli-tl',68); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong></div>
            <?php endforeach; ?>
        </div>
        <span class="ckli-open">Chi tiết trận đấu ↗</span>
    </a>
    <?php
}

function ckli_fixture_list( $list, $title, $more='lich-thi-dau/' ) {
    ?>
    <section class="ckli-mc">
        <div class="ckli-mc-h"><h2 class="ckli-mc-title"><?php echo esc_html($title); ?></h2><label class="ckli-filter"><input type="search" aria-label="Lọc trận đấu" placeholder="Lọc đội hoặc giải" data-filter></label></div>
        <div class="ckli-mc-b"><?php echo ckli_groups_html($list); ?></div>
        <a class="ckli-allgames" href="<?php echo esc_url(home_url($more)); ?>">Xem tất cả →</a>
    </section>
    <?php
}

function ckli_competitions( $list, $table=false ) {
    ?>
    <nav class="ckli-badges" aria-label="Chọn giải đấu">
    <?php foreach($list as $l) : ?>
        <a href="<?php echo esc_url($table?ckli_url_standings($l):ckli_url_league($l)); ?>"><?php echo ckli_img($l['logo'],$l['name'],'ckli-ll',32,'league'); ?><b><?php echo esc_html($l['name']); ?></b></a>
    <?php endforeach; ?>
    </nav>
    <?php
}

function ckli_calendar( $start, $end ) {
    $date=new DateTimeImmutable('today',new DateTimeZone('Asia/Ho_Chi_Minh'));
    echo '<nav class="ckli-daysheet" aria-label="Lịch theo ngày">';
    for ($i=$start;$i<=$end;$i++) {
        $d=$date->modify($i.' days');
        $url=home_url(($i<0?'ket-qua-bong-da/#':'lich-thi-dau/#').$d->format('Y-m-d'));
        echo '<a href="'.esc_url($url).'"'.(!$i?' aria-current="date"':'').'><span>'.esc_html(ckli_date_label($d->format('Y-m-d'))).'</span><b>'.esc_html($d->format('d/m')).'</b></a>';
    }
    echo '</nav>';
}

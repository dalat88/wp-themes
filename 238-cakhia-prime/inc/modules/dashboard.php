<?php
defined( 'ABSPATH' ) || exit;

function ckpr_tileset( $list, $limit=6, $empty='Chưa có trận phù hợp.' ) {
    if (!$list) {
        echo '<p class="ckpr-quiet">'.esc_html($empty).'</p>';
        return;
    }
    foreach (array_slice($list,0,$limit) as $m) {
        echo '<a class="ckpr-ticket" data-mid="'.(int)$m['id'].'" href="'.esc_url(ckpr_url_match($m)).'">';
        echo '<span class="ckpr-strip">'.esc_html($m['league']['name']).ckpr_status_badge($m,true).'</span>';
        foreach (['home'=>'gh','away'=>'ga'] as $team=>$goals) {
            $t=$m[$team];
            echo '<span class="ckpr-rival">'.ckpr_img($t['logo'],$t['name'],'ckpr-tl',26).'<strong>'.esc_html($t['name']).'</strong><b '.($team==='home'?'data-sh':'data-sa').'>'.(ckpr_has_score($m)?(int)$m[$goals]:'').'</b></span>';
        }
        echo '</a>';
    }
}

function ckpr_headline_game( $m ) {
    if (!$m) {
        echo '<p class="ckpr-quiet">Chưa có dữ liệu trận đấu.</p>';
        return;
    }
    ?>
    <a class="ckpr-pitch" href="<?php echo esc_url(ckpr_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>">
        <div class="ckpr-strip"><?php echo esc_html($m['league']['name']); ?> · <?php echo esc_html(ckpr_date_label($m['date'],true)); ?></div>
        <div class="ckpr-faceoff">
            <?php foreach (['home','away'] as $team) : ?>
                <?php if ('away'===$team) : ?>
                    <div class="ckpr-points"><strong><b data-sh><?php echo ckpr_has_score($m)?(int)$m['gh']:''; ?></b><i><?php echo ckpr_has_score($m)?'–':'VS'; ?></i><b data-sa><?php echo ckpr_has_score($m)?(int)$m['ga']:''; ?></b></strong><?php echo ckpr_status_badge($m); ?></div>
                <?php endif; ?>
                <div class="ckpr-squad"><?php echo ckpr_img($m[$team]['logo'],$m[$team]['name'],'ckpr-tl',68); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong></div>
            <?php endforeach; ?>
        </div>
        <span class="ckpr-open">Chi tiết trận đấu ↗</span>
    </a>
    <?php
}

function ckpr_fixture_list( $list, $title, $more='lich-thi-dau/' ) {
    ?>
    <section class="ckpr-mc">
        <div class="ckpr-mc-h"><h2 class="ckpr-mc-title"><?php echo esc_html($title); ?></h2><label class="ckpr-filter"><input type="search" aria-label="Lọc trận đấu" placeholder="Lọc đội hoặc giải" data-filter></label></div>
        <div class="ckpr-mc-b"><?php echo ckpr_groups_html($list); ?></div>
        <a class="ckpr-allgames" href="<?php echo esc_url(home_url($more)); ?>">Xem tất cả →</a>
    </section>
    <?php
}

function ckpr_competitions( $list, $table=false ) {
    ?>
    <nav class="ckpr-badges" aria-label="Chọn giải đấu">
    <?php foreach($list as $l) : ?>
        <a href="<?php echo esc_url($table?ckpr_url_standings($l):ckpr_url_league($l)); ?>"><?php echo ckpr_img($l['logo'],$l['name'],'ckpr-ll',32,'league'); ?><b><?php echo esc_html($l['name']); ?></b></a>
    <?php endforeach; ?>
    </nav>
    <?php
}

function ckpr_calendar( $start, $end ) {
    $date=new DateTimeImmutable('today',new DateTimeZone('Asia/Ho_Chi_Minh'));
    echo '<nav class="ckpr-daysheet" aria-label="Lịch theo ngày">';
    for ($i=$start;$i<=$end;$i++) {
        $d=$date->modify($i.' days');
        $url=home_url(($i<0?'ket-qua-bong-da/#':'lich-thi-dau/#').$d->format('Y-m-d'));
        echo '<a href="'.esc_url($url).'"'.(!$i?' aria-current="date"':'').'><span>'.esc_html(ckpr_date_label($d->format('Y-m-d'))).'</span><b>'.esc_html($d->format('d/m')).'</b></a>';
    }
    echo '</nav>';
}

<?php
defined('ABSPATH') || exit;
$data = bdtnc_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = bdtnc_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'bdtn_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . bdtnc_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('bdtn-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="bdtn-casing bdtn-homebase" data-account data-api="<?php echo esc_url(rest_url('bdtnc/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('bdtnc_account_crumbs', ''); ?>

    <section class="bdtn-homebase-hero">
        <label class="bdtn-homebase-photo" title="Đổi ảnh đại diện">
            <span class="bdtn-homebase-av<?php echo !empty($av['e']) ? ' bdtn-can-emoji' : ''; ?><?php echo !empty($av['p']) ? ' bdtn-can-photo' : ''; ?>" data-acc-av style="--bdtn-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="bdtn-homebase-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="bdtn-homebase-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="bdtn-homebase-who">
            <span class="bdtn-homebase-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="bdtn-homebase-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="bdtn-homebase-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="bdtn-homebase-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="bdtn-homebase-links">
            <?php if (($talk = (string) apply_filters('bdtnc_chat_page', '')) !== '' && bdtnc_chat_rooms()) : ?><a class="bdtn-homebase-btn bdtn-can-live" href="<?php echo esc_url($talk); ?>"><i class="bdtn-blip" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="bdtn-homebase-btn bdtn-can-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="bdtn-homebase-btn bdtn-can-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="bdtn-homebase-notice bdtn-can-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="bdtn-homebase-tabs" data-acc-tabs>
        <div class="bdtn-homebase-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="bdtn-homebase-<?php echo esc_attr($k); ?>-tab" aria-controls="bdtn-homebase-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="bdtn-homebase-card" method="post" role="tabpanel" id="bdtn-homebase-profile" aria-labelledby="bdtn-homebase-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('bdtnc_account'); ?>
            <input type="hidden" name="bdtnc_account" value="name">
            <label class="bdtn-homebase-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="bdtn-homebase-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="bdtn-homebase-row">
                <label class="bdtn-homebase-field"><span>Tên đăng nhập</span><input id="bdtn-homebase-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="bdtn-homebase-field"><span>Email</span><input id="bdtn-homebase-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="bdtn-homebase-btn">Lưu thay đổi</button>
        </form>

        <section class="bdtn-homebase-card" role="tabpanel" id="bdtn-homebase-avatar" aria-labelledby="bdtn-homebase-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="bdtn-homebase-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="bdtn-homebase-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="bdtn-homebase-opt bdtn-can-letter<?php echo $current === '' ? ' bdtn-can-on' : ''; ?>" data-pick="" style="--bdtn-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (bdtnc_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="bdtn-homebase-opt<?php echo $current === 't:' . $tid ? ' bdtn-can-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(bdtnc_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (BDTNC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="bdtn-homebase-opt bdtn-can-emoji<?php echo $current === 'e:' . $e ? ' bdtn-can-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="bdtn-homebase-card" method="post" role="tabpanel" id="bdtn-homebase-security" aria-labelledby="bdtn-homebase-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('bdtnc_account'); ?>
            <input type="hidden" name="bdtnc_account" value="password">
            <label class="bdtn-homebase-field"><span>Mật khẩu hiện tại</span><input type="password" id="bdtn-homebase-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="bdtn-homebase-row">
                <label class="bdtn-homebase-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="bdtn-homebase-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="bdtn-homebase-field"><span>Nhập lại</span><input type="password" id="bdtn-homebase-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="bdtn-homebase-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();

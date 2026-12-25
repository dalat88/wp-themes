<?php
defined('ABSPATH') || exit;
$data = nwgc_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = nwgc_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'nwg_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . nwgc_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('nwg-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="nwg-shellbox nwg-profile" data-account data-api="<?php echo esc_url(rest_url('nwgc/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('nwgc_account_crumbs', ''); ?>

    <section class="nwg-profile-hero">
        <label class="nwg-profile-photo" title="Đổi ảnh đại diện">
            <span class="nwg-profile-av<?php echo !empty($av['e']) ? ' nwg-be-emoji' : ''; ?><?php echo !empty($av['p']) ? ' nwg-be-photo' : ''; ?>" data-acc-av style="--nwg-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="nwg-profile-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="nwg-profile-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="nwg-profile-who">
            <span class="nwg-profile-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="nwg-profile-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="nwg-profile-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="nwg-profile-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="nwg-profile-links">
            <?php if (($talk = (string) apply_filters('nwgc_chat_page', '')) !== '' && nwgc_chat_rooms()) : ?><a class="nwg-profile-btn nwg-be-live" href="<?php echo esc_url($talk); ?>"><i class="nwg-blip" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="nwg-profile-btn nwg-be-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="nwg-profile-btn nwg-be-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="nwg-profile-notice nwg-be-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="nwg-profile-tabs" data-acc-tabs>
        <div class="nwg-profile-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="nwg-profile-<?php echo esc_attr($k); ?>-tab" aria-controls="nwg-profile-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="nwg-profile-card" method="post" role="tabpanel" id="nwg-profile-profile" aria-labelledby="nwg-profile-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('nwgc_account'); ?>
            <input type="hidden" name="nwgc_account" value="name">
            <label class="nwg-profile-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="nwg-profile-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="nwg-profile-row">
                <label class="nwg-profile-field"><span>Tên đăng nhập</span><input id="nwg-profile-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="nwg-profile-field"><span>Email</span><input id="nwg-profile-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="nwg-profile-btn">Lưu thay đổi</button>
        </form>

        <section class="nwg-profile-card" role="tabpanel" id="nwg-profile-avatar" aria-labelledby="nwg-profile-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="nwg-profile-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="nwg-profile-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="nwg-profile-opt nwg-be-letter<?php echo $current === '' ? ' nwg-be-on' : ''; ?>" data-pick="" style="--nwg-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (nwgc_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="nwg-profile-opt<?php echo $current === 't:' . $tid ? ' nwg-be-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(nwgc_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (NWGC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="nwg-profile-opt nwg-be-emoji<?php echo $current === 'e:' . $e ? ' nwg-be-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="nwg-profile-card" method="post" role="tabpanel" id="nwg-profile-security" aria-labelledby="nwg-profile-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('nwgc_account'); ?>
            <input type="hidden" name="nwgc_account" value="password">
            <label class="nwg-profile-field"><span>Mật khẩu hiện tại</span><input type="password" id="nwg-profile-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="nwg-profile-row">
                <label class="nwg-profile-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="nwg-profile-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="nwg-profile-field"><span>Nhập lại</span><input type="password" id="nwg-profile-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="nwg-profile-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();

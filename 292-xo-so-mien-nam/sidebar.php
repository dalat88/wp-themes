<?php
defined('ABSPATH') || exit;
?>
<aside class="s154-beside" aria-label="Cột phụ">
    <?php
    echo s154_section('Đọc tiếp', s154_post_grid(s154_posts(5, '', 1), 's154-stories-slim'));
    dynamic_sidebar('s154-beside');
    ?>
</aside>

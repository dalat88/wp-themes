<?php
defined('ABSPATH') || exit;

function s252_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s252_contact_form(), 'ttl' => -1);
}

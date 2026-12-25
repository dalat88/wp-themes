<?php
defined('ABSPATH') || exit;

function s263_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s263_contact_form(), 'ttl' => -1);
}

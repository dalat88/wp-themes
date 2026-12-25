<?php
defined('ABSPATH') || exit;

function s256_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s256_contact_form(), 'ttl' => -1);
}

<?php
defined('ABSPATH') || exit;

function s288_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s288_contact_form(), 'ttl' => -1);
}

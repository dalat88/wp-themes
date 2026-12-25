<?php
defined('ABSPATH') || exit;

function s241_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s241_contact_form(), 'ttl' => -1);
}

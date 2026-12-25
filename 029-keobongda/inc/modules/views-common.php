<?php
defined('ABSPATH') || exit;

function s230_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s230_contact_form(), 'ttl' => -1);
}

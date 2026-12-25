<?php
defined('ABSPATH') || exit;

function s265_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s265_contact_form(), 'ttl' => -1);
}

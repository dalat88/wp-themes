<?php
defined('ABSPATH') || exit;

function s215_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s215_contact_form(), 'ttl' => -1);
}

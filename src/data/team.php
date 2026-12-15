<?php

function load_team() {
    static $team = null;

    if ($team === null) {
        $data = json_decode(file_get_contents(__DIR__ . '/team.json'), true);
        $team = $data['team'] ?? [];
    }

    return $team;
}

function find_team_member($username) {
    foreach (load_team() as $member) {
        if (($member['username'] ?? '') === $username) {
            return $member;
        }
    }

    return null;
}

function team_member_from_path($path) {
    if (!is_string($path) || preg_match('#^/team/([^/]+)/$#', $path, $matches) !== 1) {
        return null;
    }

    return find_team_member(rawurldecode($matches[1]));
}

function member_bio($member) {
    return trim((string) ($member['description'] ?? ''));
}

function escape_html($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function limit_text($text, $limit) {
    $chars = preg_split('//u', $text, -1, PREG_SPLIT_NO_EMPTY);

    if ($chars === false || count($chars) <= $limit) {
        return $text;
    }

    $cut = implode('', array_slice($chars, 0, $limit - 1));
    $space = strrpos($cut, ' ');

    if ($space !== false && $space > 80) {
        $cut = substr($cut, 0, $space);
    }

    return rtrim($cut, " \t,;:.") . '…';
}

function member_meta_description($member, $siteName) {
    $bio = member_bio($member);

    if ($bio !== '') {
        return limit_text(preg_replace('/\s+/u', ' ', $bio), 160);
    }

    return $member['name'] . ', ' . $member['position'] . ' de ' . $siteName . '.';
}

function format_member_bio($member) {
    $bio = member_bio($member);

    if ($bio === '') {
        return '';
    }

    $html = '';
    $blocks = preg_split('/(?:\r\n|\n|\r){2,}/', $bio);

    foreach ($blocks as $block) {
        $block = trim($block);

        if ($block === '') {
            continue;
        }

        $html .= '<p>' . nl2br(escape_html($block), false) . '</p>';
    }

    return $html;
}

function member_structured_data($member, $site) {
    $memberUrl = $site['url'] . '/team/' . rawurlencode($member['username']) . '/';
    $person = [
        '@type' => ['Person', 'Attorney'],
        '@id' => $memberUrl . '#person',
        'name' => $member['name'],
        'jobTitle' => $member['position'],
        'url' => $memberUrl,
        'worksFor' => ['@id' => $site['url'] . '/#organization'],
    ];

    $email = trim((string) ($member['email'] ?? ''));
    if ($email !== '') {
        $person['email'] = $email;
    }

    $image = trim((string) ($member['image'] ?? ''));
    if ($image !== '') {
        $person['image'] = $site['url'] . $image;
    }

    $bio = member_bio($member);
    if ($bio !== '') {
        $person['description'] = $bio;
    }

    return [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $site['url'] . '/#organization',
                'name' => $site['name'],
                'legalName' => $site['legalName'],
                'url' => $site['url'] . '/',
                'logo' => $site['url'] . $site['logo'],
                'email' => $site['email'],
                'telephone' => $site['telephone'],
                'address' => array_merge(['@type' => 'PostalAddress'], $site['address']),
            ],
            $person,
        ],
    ];
}

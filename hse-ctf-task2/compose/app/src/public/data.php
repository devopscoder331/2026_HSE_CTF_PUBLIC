<?php
/**
 * Фейковые данные для отрисовки панели. Никаких реальных IP/хостов —
 * только документационные диапазоны (RFC 5737) и выдуманные доменные имена.
 */

$C2_STATS = [
    'total'      => 18342,
    'online'     => 11820,
    'idle'       => 4318,
    'offline'    => 2204,
    'cpu_avg'    => 38,
    'mem_avg'    => 61,
    'tasks_24h'  => 742,
    'errors_24h' => 19,
];

$BOTS = [
    ['id' => 'b-7f3a91', 'ip' => '203.0.113.42',  'os' => 'Win10 22H2', 'arch' => 'x64', 'country' => 'DE', 'status' => 'online',    'last_seen' => '12s ago', 'last_seen_s' => 12],
    ['id' => 'b-9c2d18', 'ip' => '203.0.113.117', 'os' => 'Win11 23H2', 'arch' => 'x64', 'country' => 'NL', 'status' => 'executing', 'last_seen' => '2s ago',  'last_seen_s' => 2],
    ['id' => 'b-1a44e0', 'ip' => '198.51.100.8',  'os' => 'Linux 6.1',  'arch' => 'x64', 'country' => 'US', 'status' => 'idle',      'last_seen' => '1m ago',  'last_seen_s' => 68],
    ['id' => 'b-44ff02', 'ip' => '198.51.100.55', 'os' => 'Win10 21H2', 'arch' => 'x86', 'country' => 'BR', 'status' => 'online',    'last_seen' => '4s ago',  'last_seen_s' => 4],
    ['id' => 'b-2bb7c1', 'ip' => '203.0.113.201', 'os' => 'Android 13', 'arch' => 'arm', 'country' => 'IN', 'status' => 'online',    'last_seen' => '18s ago', 'last_seen_s' => 18],
    ['id' => 'b-d8e211', 'ip' => '198.51.100.91', 'os' => 'macOS 14.4', 'arch' => 'arm', 'country' => 'JP', 'status' => 'offline',   'last_seen' => '34m ago', 'last_seen_s' => 2040],
    ['id' => 'b-3f0a7c', 'ip' => '203.0.113.77',  'os' => 'Win11 23H2', 'arch' => 'x64', 'country' => 'PL', 'status' => 'online',    'last_seen' => '8s ago',  'last_seen_s' => 8],
    ['id' => 'b-77edc4', 'ip' => '198.51.100.144','os' => 'Linux 5.15', 'arch' => 'x64', 'country' => 'TR', 'status' => 'idle',      'last_seen' => '3m ago',  'last_seen_s' => 192],
    ['id' => 'b-c01f93', 'ip' => '203.0.113.5',   'os' => 'Win10 22H2', 'arch' => 'x64', 'country' => 'FR', 'status' => 'executing', 'last_seen' => '0s ago',  'last_seen_s' => 0],
    ['id' => 'b-5e9b22', 'ip' => '198.51.100.231','os' => 'Win Srv 22', 'arch' => 'x64', 'country' => 'CZ', 'status' => 'online',    'last_seen' => '22s ago', 'last_seen_s' => 22],
    ['id' => 'b-aa10d7', 'ip' => '203.0.113.158', 'os' => 'Android 14', 'arch' => 'arm', 'country' => 'ID', 'status' => 'online',    'last_seen' => '6s ago',  'last_seen_s' => 6],
    ['id' => 'b-12345e', 'ip' => '198.51.100.13', 'os' => 'Linux 6.6',  'arch' => 'arm', 'country' => 'KZ', 'status' => 'idle',      'last_seen' => '7m ago',  'last_seen_s' => 420],
];

$TASKS = [
    ['id' => 'T-2401', 'name' => 'recon.profile',     'targets' => 'all:DE,PL',  'status' => 'running',   'progress' => 84, 'started' => '14:02:11'],
    ['id' => 'T-2402', 'name' => 'creds.harvest',     'targets' => 'tag=corp',   'status' => 'running',   'progress' => 41, 'started' => '14:08:54'],
    ['id' => 'T-2403', 'name' => 'screenshot.capture','targets' => 'b-9c2d18',   'status' => 'queued',    'progress' => 0,  'started' => '—'],
    ['id' => 'T-2404', 'name' => 'tunnel.open',       'targets' => 'b-c01f93',   'status' => 'running',   'progress' => 12, 'started' => '14:11:02'],
    ['id' => 'T-2405', 'name' => 'file.exfil',        'targets' => 'tag=hr',     'status' => 'completed', 'progress' => 100,'started' => '13:44:00'],
    ['id' => 'T-2406', 'name' => 'beacon.update',     'targets' => 'all',        'status' => 'completed', 'progress' => 100,'started' => '12:00:00'],
    ['id' => 'T-2407', 'name' => 'recon.profile',     'targets' => 'all:US',     'status' => 'failed',    'progress' => 27, 'started' => '11:18:32'],
];

$MODULES = [
    ['name' => 'recon',         'version' => '1.4.2', 'size' => '184 KB', 'platforms' => 'win/linux/darwin/android', 'status' => 'enabled'],
    ['name' => 'creds',         'version' => '2.1.0', 'size' => '312 KB', 'platforms' => 'win/linux/darwin',         'status' => 'enabled'],
    ['name' => 'screenshot',    'version' => '0.9.7', 'size' => '96 KB',  'platforms' => 'win/darwin',               'status' => 'enabled'],
    ['name' => 'tunnel',        'version' => '1.2.1', 'size' => '210 KB', 'platforms' => 'win/linux',                'status' => 'enabled'],
    ['name' => 'exfil',         'version' => '1.0.5', 'size' => '128 KB', 'platforms' => 'win/linux/darwin',         'status' => 'enabled'],
    ['name' => 'persistence',   'version' => '0.6.3', 'size' => '74 KB',  'platforms' => 'win',                      'status' => 'beta'],
    ['name' => 'antivm',        'version' => '0.3.1', 'size' => '52 KB',  'platforms' => 'win/linux',                'status' => 'beta'],
    ['name' => 'wiper',         'version' => '0.1.0', 'size' => '38 KB',  'platforms' => 'win',                      'status' => 'disabled'],
];

$LOGS = [
    ['ts' => '14:11:42', 'lvl' => 'info',  'msg' => 'b-c01f93 :: tunnel.open => session opened on 47.x.x.x:443'],
    ['ts' => '14:11:21', 'lvl' => 'warn',  'msg' => 'b-44ff02 :: heartbeat skew = 9s (drift detected)'],
    ['ts' => '14:11:02', 'lvl' => 'info',  'msg' => 'task T-2404 dispatched to b-c01f93'],
    ['ts' => '14:10:48', 'lvl' => 'info',  'msg' => 'b-2bb7c1 :: recon.profile => 412 entries collected'],
    ['ts' => '14:09:30', 'lvl' => 'error', 'msg' => 'b-d8e211 :: handshake failed (timeout after 8s)'],
    ['ts' => '14:08:54', 'lvl' => 'info',  'msg' => 'task T-2402 dispatched to tag=corp (n=274)'],
    ['ts' => '14:07:11', 'lvl' => 'info',  'msg' => 'b-aa10d7 :: registered (Android 14, ID)'],
    ['ts' => '14:05:02', 'lvl' => 'warn',  'msg' => 'relay-us1 :: 502 from upstream, retrying via relay-eu1'],
    ['ts' => '14:02:11', 'lvl' => 'info',  'msg' => 'task T-2401 dispatched to all:DE,PL (n=1842)'],
    ['ts' => '14:00:00', 'lvl' => 'info',  'msg' => 'operator fenrir signed in from 10.42.0.7'],
];

function c2_status_class(string $s): string {
    return match ($s) {
        'online', 'executing', 'running', 'completed', 'enabled' => 'st-ok',
        'idle', 'queued', 'beta'                                 => 'st-warn',
        'offline', 'failed', 'disabled'                          => 'st-bad',
        default                                                  => 'st-muted',
    };
}

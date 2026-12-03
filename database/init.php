<?php

function initDatabase(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS projects (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            title        TEXT    NOT NULL,
            title_line2  TEXT    NOT NULL DEFAULT '',
            type         TEXT    NOT NULL DEFAULT '',
            type_bg      TEXT    NOT NULL DEFAULT 'rgba(255,255,255,0.1)',
            type_color   TEXT    NOT NULL DEFAULT '#ffffff',
            short_desc   TEXT    NOT NULL DEFAULT '',
            full_desc    TEXT    NOT NULL DEFAULT '',
            features     TEXT    NOT NULL DEFAULT '[]',
            stack        TEXT    NOT NULL DEFAULT '[]',
            stack_colors TEXT    NOT NULL DEFAULT '[]',
            stats        TEXT    NOT NULL DEFAULT '{}',
            images       TEXT    NOT NULL DEFAULT '[]',
            live_url     TEXT    NOT NULL DEFAULT '#',
            github_url   TEXT    NOT NULL DEFAULT '#',
            figma_url    TEXT    NOT NULL DEFAULT '#',
            sort_order   INTEGER NOT NULL DEFAULT 0,
            created_at   TEXT    NOT NULL DEFAULT (datetime('now'))
        )
    ");

    // Seed sample data only once
    $count = (int) $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    if ($count === 0) {
        $stmt = $pdo->prepare("
            INSERT INTO projects
                (title, title_line2, type, type_bg, type_color, short_desc, full_desc, features, stack, stack_colors, stats, images, live_url, github_url, figma_url, sort_order)
            VALUES
                (:title, :title_line2, :type, :type_bg, :type_color, :short_desc, :full_desc, :features, :stack, :stack_colors, :stats, :images, :live_url, :github_url, :figma_url, :sort_order)
        ");

        $samples = [
            [
                'title'       => 'متجر ملابس',
                'title_line2' => 'WooCommerce',
                'type'        => 'WordPress',
                'type_bg'     => 'rgba(255,92,0,0.15)',
                'type_color'  => '#FF5C00',
                'short_desc'  => 'متجر إلكتروني احترافي لبيع الملابس مبني بـ WordPress و WooCommerce مع نظام دفع متعدد.',
                'full_desc'   => 'منصة تجارة إلكترونية متكاملة لبيع الملابس بُنيت بـ WordPress و WooCommerce. تم النشر على سيرفر cPanel.',
                'features'    => json_encode(['نظام دفع متعدد', 'لوحة تحكم كاملة', 'نظام كوبونات', 'نشر على cPanel']),
                'stack'       => json_encode(['WordPress', 'WooCommerce', 'PHP', 'MySQL']),
                'stack_colors'=> json_encode(['tag-orange', 'tag-orange', 'tag-orange', 'tag-teal']),
                'stats'       => json_encode(['duration'=>'6 أسابيع', 'role'=>'Full Stack', 'status'=>'مكتمل', 'year'=>'2024']),
                'images'      => json_encode([
                    'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=900&q=80',
                ]),
                'live_url'    => '#',
                'github_url'  => '#',
                'figma_url'   => '#',
                'sort_order'  => 1,
            ],
        ];

        foreach ($samples as $row) {
            $stmt->execute($row);
        }
    }
}

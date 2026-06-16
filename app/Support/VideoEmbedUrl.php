<?php

namespace App\Support;

/**
 * Mengubah tautan YouTube umum (tonton, share, pendek) menjadi URL embed yang boleh dipakai di iframe.
 */
final class VideoEmbedUrl
{
    private const FALLBACK = 'https://www.youtube.com/embed/dQw4w9WgXcQ';

    /**
     * URL aman untuk atribut src iframe video beranda (YouTube → /embed/…).
     */
    public static function iframeSrcFromStoredUrl(?string $raw): string
    {
        if ($raw === null) {
            return self::FALLBACK;
        }

        $url = trim($raw);
        if ($url === '') {
            return self::FALLBACK;
        }

        if (str_contains($url, '<iframe')) {
            if (preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $url, $m)) {
                $url = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        $youtube = self::tryYoutubeEmbed($url);
        if ($youtube !== null) {
            return $youtube;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return self::FALLBACK;
    }

    private static function tryYoutubeEmbed(string $url): ?string
    {
        $decoded = rawurldecode($url);

        if (preg_match('#^https?://(?:www\.|m\.)?youtube\.com/embed/([a-zA-Z0-9_-]{6,})#i', $decoded, $m)) {
            return self::embedBase($m[1]).self::timeOrEmpty($decoded);
        }

        if (preg_match('#[?&]v=([a-zA-Z0-9_-]{6,})#i', $decoded, $m)) {
            return self::embedBase($m[1]).self::timeOrEmpty($decoded);
        }

        if (preg_match('#youtu\.be/([a-zA-Z0-9_-]{6,})#i', $decoded, $m)) {
            return self::embedBase($m[1]).self::timeOrEmpty($decoded);
        }

        if (preg_match('#youtube\.com/shorts/([a-zA-Z0-9_-]{6,})#i', $decoded, $m)) {
            return self::embedBase($m[1]);
        }

        if (preg_match('#youtube\.com/live/([a-zA-Z0-9_-]{6,})#i', $decoded, $m)) {
            return self::embedBase($m[1]);
        }

        return null;
    }

    private static function embedBase(string $videoId): string
    {
        return 'https://www.youtube.com/embed/'.$videoId;
    }

    /**
     * Mulai putar dari detik ke-t (t= / start= pada URL asli).
     */
    private static function timeOrEmpty(string $decoded): string
    {
        if (preg_match('/[?&]t=(\d+)/i', $decoded, $m)) {
            return '?start='.(int) $m[1];
        }
        if (preg_match('/[?&]start=(\d+)/i', $decoded, $m)) {
            return '?start='.(int) $m[1];
        }

        return '';
    }
}

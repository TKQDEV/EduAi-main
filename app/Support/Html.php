<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Làm sạch HTML do giảng viên nhập (mô tả khoá học, nội dung bài đọc) trước khi in ra bằng {!! !!}.
 * Chỉ giữ thẻ định dạng an toàn, xoá toàn bộ thuộc tính (onclick, style...) trừ href http/https của thẻ <a>.
 * => chống tấn công XSS lưu trữ (stored XSS).
 */
class Html
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'ul', 'ol', 'li',
        'h2', 'h3', 'h4', 'blockquote', 'code', 'pre', 'a', 'hr', 'span',
    ];

    public static function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $doc = new DOMDocument;
        libxml_use_internal_errors(true);
        // Bọc trong div + khai báo UTF-8 để giữ đúng tiếng Việt
        $doc->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $doc->getElementsByTagName('div')->item(0);
        self::sanitize($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $doc->saveHTML($child);
        }

        return $output;
    }

    private static function sanitize(DOMNode $node): void
    {
        // Duyệt ngược vì có thể xoá/thay node trong lúc duyệt
        for ($i = $node->childNodes->length - 1; $i >= 0; $i--) {
            $child = $node->childNodes->item($i);

            if ($child->nodeType === XML_COMMENT_NODE) {
                $node->removeChild($child);

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Thẻ nguy hiểm: xoá cả nội dung
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'svg', 'math'], true)) {
                $node->removeChild($child);

                continue;
            }

            self::sanitize($child);

            // Thẻ không nằm trong danh sách: giữ lại nội dung chữ, bỏ thẻ
            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            $href = $tag === 'a' ? $child->getAttribute('href') : null;
            while ($child->attributes->length) {
                $child->removeAttribute($child->attributes->item(0)->name);
            }

            if ($href && preg_match('~^https?://~i', $href)) {
                $child->setAttribute('href', $href);
                $child->setAttribute('target', '_blank');
                $child->setAttribute('rel', 'nofollow noopener noreferrer');
            }
        }
    }
}

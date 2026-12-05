<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Chuẩn hoá văn bản trước khi gửi cho AI: bỏ thẻ HTML, gộp khoảng trắng, cắt độ dài để kiểm soát token.
 */
class AiText
{
    public static function plain(?string $text, int $limit = 10000): string
    {
        $plain = html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</li>', '</h2>', '</h3>'], "\n", (string) $text)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = trim(preg_replace(["/[ \t]+/u", "/\n{3,}/u"], [' ', "\n\n"], $plain) ?? '');

        return $plain === '' ? '(không có)' : Str::limit($plain, $limit, ' …');
    }
}

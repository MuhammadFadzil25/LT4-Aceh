<?php

namespace App\Services\Dokumen;

use Illuminate\Support\Facades\Storage;

class PembuatPdfService
{
    public function generate(string $title, array $lines = []): string
    {
        $escape = static function (string $text): string {
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;

            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
        };

        $streamLines = [
            'BT',
            '/F1 15 Tf',
            '50 780 Td',
            '('.$escape($title).') Tj',
            '/F1 10 Tf',
            '0 -24 Td',
            '(Kwartir Daerah Gerakan Pramuka Aceh - LT-IV Seulawah Scout Camp, Pidie, Aceh) Tj',
            '0 -18 Td',
            '(________________________________________________________________________) Tj',
        ];

        foreach (array_slice($lines, 0, 28) as $line) {
            $streamLines[] = '0 -18 Td';
            $streamLines[] = '('.$escape((string) $line).') Tj';
        }

        $streamLines[] = 'ET';
        $stream = implode("\n", $streamLines)."\n";

        $objects = [];
        $objects[1] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
        $objects[2] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $objects[3] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n";
        $objects[4] = "4 0 obj\n<< /Length ".strlen($stream)." >>\nstream\n".$stream."endstream\nendobj\n";
        $objects[5] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $body) {
            $offsets[$index] = strlen($pdf);
            $pdf .= $body;
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($objects as $index => $body) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$index]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xrefOffset."\n%%EOF\n";

        return $pdf;
    }

    public function ensureFile(string $relativePublicPath, string $title, array $lines = [], string $diskName = 'local'): array
    {
        $disk = Storage::disk($diskName);
        if (! $disk->exists($relativePublicPath)) {
            $disk->put($relativePublicPath, $this->generate($title, $lines));
        }

        return [
            'path' => $relativePublicPath,
            'size' => $disk->size($relativePublicPath),
            'mime' => 'application/pdf',
        ];
    }
}

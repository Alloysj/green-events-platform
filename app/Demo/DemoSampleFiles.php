<?php

namespace App\Demo;

class DemoSampleFiles
{
    public static function ensureBundled(): void
    {
        $dir = resource_path('demo/files');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $pdfs = [
            'forum-agenda.pdf' => 'Bank-2 Sustainability Forum - Illustrative agenda',
            'catering-menu.pdf' => 'Savannah Plate Caterers - Forum menu (fictional)',
            'venue-safety-pack.pdf' => 'Mara Conference Pavilion - Safety pack (fictional)',
            'waste-plan.pdf' => 'Forum waste segregation plan (fictional)',
            'insurance-certificate.pdf' => 'Savannah Plate insurance certificate (fictional)',
            'volunteer-brief.pdf' => 'Thika Road volunteer day brief (fictional)',
            'assembly-programme.pdf' => 'Bank-2 Annual Stakeholder Assembly programme',
            'disclosure-note.pdf' => 'Upper Hill disclosure note (fictional)',
            'waste-licence.pdf' => 'Upcycle Kenya waste licence (fictional)',
            'client-invite.pdf' => 'Westlands client evening invitation (fictional)',
            'workshop-slides.pdf' => 'Nakuru supplier ESG workshop slides (fictional)',
            'retreat-brief.pdf' => 'Karen leadership retreat brief (fictional)',
            'print-spec.pdf' => 'EcoPrint assembly print specification (fictional)',
            'supporting-note.pdf' => 'Bank-2 demo supporting note (fictional)',
            'illustrative-demo-report.pdf' => 'Illustrative demo report',
        ];

        foreach ($pdfs as $filename => $title) {
            $path = $dir.DIRECTORY_SEPARATOR.$filename;
            if (! is_file($path)) {
                file_put_contents($path, self::pdf($title));
            }
        }

        $csvs = [
            'transport-manifest.csv' => "passenger,route,vehicle\nAmina Odhiambo,Nairobi-Nakuru,KDA 214K\nJames Mutiso,Nairobi-Nakuru,KDA 214K\n",
            'attendance-register.csv' => "name,organisation,attended\nGrace Wanjiku,Bank-2,yes\nDaniel Kiprop,Rift Valley Shuttle Co.,yes\n",
        ];

        foreach ($csvs as $filename => $contents) {
            $path = $dir.DIRECTORY_SEPARATOR.$filename;
            if (! is_file($path)) {
                file_put_contents($path, $contents);
            }
        }
    }

    public static function pdf(string $title): string
    {
        $safe = preg_replace('/[^\x20-\x7E]/', '', $title) ?: 'Illustrative demo report';
        $stream = "BT /F1 16 Tf 72 720 Td (".$safe.") Tj ET\nBT /F1 11 Tf 72 690 Td (Fictional Bank-2 stakeholder demo artifact. Not an operational record.) Tj ET";
        $len = strlen($stream);

        $objects = [];
        $objects[] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>';
        $objects[] = "<< /Length {$len} >>\nstream\n{$stream}\nendstream";
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $i => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n{$object}\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".count($offsets)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i < count($offsets); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size ".count($offsets)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }
}

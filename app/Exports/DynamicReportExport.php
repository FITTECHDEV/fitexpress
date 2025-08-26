<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class DynamicReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function collection(): Collection
    {
        // Convert data to collection, ensuring objects are cast to arrays
        return collect($this->data)->map(function ($item) {
            return (array) $item;
        });
    }

    public function headings(): array
    {
        if (empty($this->data)) {
            return [];
        }

        // Get raw column names from the first row
        $rawHeadings = array_keys((array) $this->data[0]);

        // Optional: Map SQL column aliases to user-friendly names
        $headingMap = [
            'Shipment No' => 'Shipment Number',
            'Tracking No' => 'Tracking Number',
            'Shipment Type' => 'Service Type',
            'Service Type' => 'Document Type',
            'Origin Country' => 'Origin',
            'Destination Country' => 'Destination',
            'Service Provider' => 'Service Provider',
            'Declared Value' => 'Declared Value',
            'Declared Value Curr' => 'Currency',
            'No. Of PKg.' => 'Number of Packages',
            'Gross Wt. in KG' => 'Gross Weight (KG)',
            'Vol. Wt. in KG' => 'Volume Weight (KG)',
            'Chg Wt. KG' => 'Chargeable Weight (KG)',
            'Good Description' => 'Goods Description',
            'SCM Status' => 'SCM Status',
            'Vendor AWB No.' => 'Vendor AWB Number',
            'FIT Tracking / Job No' => 'FIT Tracking Number',
            'Sender Company' => 'Sender Company',
            'Sender Contact Person' => 'Sender Contact',
            'Sender State' => 'Sender State',
            'Sender Address' => 'Sender Address',
            'Sender City' => 'Sender City',
            'Sender Zip Code' => 'Sender Zip Code',
            'Sender Phone' => 'Sender Phone',
            'Sender Email' => 'Sender Email',
            'Receipient Company' => 'Recipient Company', // Note: Typo in SP (Receipient)
            'Receipient Contact Person' => 'Recipient Contact', // Note: Typo in SP
            'Receipient State' => 'Recipient State', // Note: Typo in SP
            'Receipient Address' => 'Recipient Address', // Note: Typo in SP
            'Receipient City' => 'Recipient City', // Note: Typo in SP
            'Receipient Zip Code' => 'Recipient Zip Code', // Note: Typo in SP
            'Receipient Phone' => 'Recipient Phone', // Note: Typo in SP
            'Receipient Email' => 'Recipient Email', // Note: Typo in SP
            'Number Of Items' => 'Number of Items',
            'Weight' => 'Weight (KG)',
            'Description of Items' => 'Goods Description',
            'DeclaredCurrency' => 'Declared Currency',
        ];

        // Map raw headings to user-friendly names
        return array_map(function ($heading) use ($headingMap) {
            return $headingMap[$heading] ?? $heading;
        }, $rawHeadings);
    }

    public function styles(Worksheet $sheet): array
    {
        // Bold the header row
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function columnWidths(): array
    {
        // Auto-size columns based on content (approximate widths)
        $widths = [];
        if (!empty($this->data)) {
            $headings = array_keys((array) $this->data[0]);
            foreach ($headings as $index => $heading) {
                // Set approximate column widths (adjust as needed)
                $widths[chr(65 + $index)] = strlen($heading) > 20 ? 30 : 20;
            }
        }
        return $widths;
    }
}

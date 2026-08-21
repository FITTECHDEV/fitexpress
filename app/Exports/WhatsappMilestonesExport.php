<?php

namespace App\Exports;

use Illuminate\Database\Query\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class WhatsappMilestonesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    protected Builder $query;

    public function __construct(Builder $query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    public function headings(): array
    {
        return [
            'Job No',
            'Activity',
            'Activity Code',
            'Process Type',
            'Profile',
            'Direction',
            'From',
            'Message Type',
            'Status',
            'Body',
            'Error Code',
            'Error Message',
            'Created On',
        ];
    }

    public function map($row): array
    {
        return [
            $row->JobNo,
            $row->ActivityName,
            $row->ActivityCode,
            $row->ProcessType,
            $row->ProfileName,
            $row->direction,
            $row->From,
            $row->MessageType,
            strtoupper($row->SmsStatus ?? '-'),
            $row->Body,
            $row->errorCode,
            $row->errorMessage,
            $row->CreatedOn,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'M' => NumberFormat::FORMAT_DATE_DATETIME, // Created On column (was O, now shifted 2 left)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
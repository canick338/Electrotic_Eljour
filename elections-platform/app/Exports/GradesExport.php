<?php

namespace App\Exports;

use App\Models\Grade;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GradesExport implements FromCollection, WithHeadings
{
    protected $group_id;

    public function __construct($group_id)
    {
        $this->group_id = $group_id;
    }

    public function collection()
    {
        return Grade::when($this->group_id, function($query) {
            $query->whereHas('user', function($q) {
                $q->where('group_id', $this->group_id);
            });
        })
            ->with(['user.group'])
            ->get()
            ->map(function($grade) {
                return [
                    'Студент' => $grade->user->name,
                    'Группа' => $grade->user->group->name,
                    'Предмет' => $grade->subject,
                    'Оценка' => $grade->value,
                    'Дата' => $grade->date
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Студент',
            'Группа',
            'Предмет',
            'Оценка',
            'Дата'
        ];
    }
}

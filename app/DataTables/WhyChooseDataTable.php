<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Models\WhyChoose;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WhyChooseDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder<WhyChoose>  $query
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('DT_RowIndex', '')
            ->addColumn('judul', function (WhyChoose $item) {
                return '<span class="fw-semibold text-dark">'.e($item->judul).'</span>';
            })
            ->addColumn('deskripsi', function (WhyChoose $item) {
                $clean = trim(html_entity_decode(strip_tags((string) $item->deskripsi), ENT_QUOTES, 'UTF-8'));

                return '<span title="'.e($clean).'">'.e(Str::limit($clean, 100)).'</span>';
            })
            ->addColumn('urutan', function (WhyChoose $item) {
                return '<span class="badge bg-secondary">'.$item->urutan.'</span>';
            })
            ->addColumn('is_active', function (WhyChoose $item) {
                return $item->is_active
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-secondary">Nonaktif</span>';
            })
            ->addColumn('action', function (WhyChoose $item) {
                $btn = '<div class="d-flex justify-content-center align-items-center" style="gap:5px">';

                $btn .= '<a href="'.route('why-choose.edit', $item->id).'"
                            class="btn btn-sm btn-warning text-white"
                            style="width:30px;height:30px;display:flex;align-items:center;justify-content:center"
                            title="Edit">
                            <i class="bi bi-pencil-fill" style="font-size:12px"></i>
                         </a>';

                $btn .= '<form action="'.route('why-choose.destroy', $item->id).'"
                              method="POST" class="m-0"
                              onsubmit="return confirm(\'Yakin ingin menghapus poin keunggulan ini?\')">'
                        .csrf_field().method_field('DELETE')
                        .'<button type="submit"
                                   class="btn btn-sm btn-danger"
                                   style="width:30px;height:30px;display:flex;align-items:center;justify-content:center"
                                   title="Hapus">
                            <i class="bi bi-trash-fill" style="font-size:12px"></i>
                          </button>
                         </form>';

                $btn .= '</div>';

                return $btn;
            })
            ->setRowId('DT_RowIndex')
            ->rawColumns(['judul', 'deskripsi', 'urutan', 'is_active', 'action']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<WhyChoose>
     */
    public function query(WhyChoose $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(['id', 'judul', 'deskripsi', 'urutan', 'is_active'])
            ->orderBy('urutan')
            ->orderBy('id');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('why-choose-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(3, 'asc')
            ->selectStyleSingle()
            ->buttons([
                Button::make('excel'),
                Button::make('csv'),
                Button::make('print'),
                Button::make('reset'),
                Button::make('reload'),
            ]);
    }

    /**
     * Get the dataTable columns definition.
     *
     * @return array<int, Column>
     */
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('No')
                ->width('5%')
                ->addClass('text-center')
                ->searchable(false)
                ->orderable(false),

            Column::make('judul')
                ->title('Judul Keunggulan')
                ->width('24%'),

            Column::make('deskripsi')
                ->title('Deskripsi'),

            Column::make('urutan')
                ->title('Urutan')
                ->width('8%')
                ->addClass('text-center'),

            Column::make('is_active')
                ->title('Status')
                ->width('10%')
                ->addClass('text-center'),

            Column::computed('action')
                ->title('Aksi')
                ->exportable(false)
                ->printable(false)
                ->width('10%')
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'WhyChoose_'.date('YmdHis');
    }
}

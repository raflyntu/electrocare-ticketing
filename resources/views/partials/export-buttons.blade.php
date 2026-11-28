<div class="d-flex flex-wrap gap-2">
    <a href="{{ route($routePrefix, 'xlsx') }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold">
        <i class="bi bi-file-earmark-excel me-1"></i> Excel (.xlsx)
    </a>
    <a href="{{ route($routePrefix, 'xls') }}" class="btn btn-sm btn-outline-success rounded-3 fw-semibold">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Excel 97-2003 (.xls)
    </a>
    <a href="{{ route($routePrefix, 'csv') }}" class="btn btn-sm btn-outline-secondary rounded-3 fw-semibold">
        <i class="bi bi-filetype-csv me-1"></i> CSV (.csv)
    </a>
    <a href="{{ route($routePrefix, 'pdf') }}" class="btn btn-sm btn-outline-danger rounded-3 fw-semibold">
        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
    </a>
</div>

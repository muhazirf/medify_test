<div class="row mb-3">
    <div class="col">
        <div class="input-group">
            <input type="text" id="filter-kode" class="form-control" placeholder="Filter Kode">
            <input type="text" id="filter-nama" class="form-control" placeholder="Filter Nama">
            <button class="btn btn-primary btn-get-data" type="button">Filter</button>
            <a href="{{ url('kategori-items') }}" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</div>

<div id="loading-filter" style="display: none; text-align: center; padding: 20px;">
    <div class="spinner-border" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

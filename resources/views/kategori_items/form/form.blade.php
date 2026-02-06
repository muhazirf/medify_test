<form method="POST"
    action="{{ url('/kategori-items/form/'.$method.(!empty($kategori) && !empty($kategori->id) ? '/'.$kategori->id : '')) }}">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode_kategori" required readonly value="{{$kategori->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" class="form-control" name="nama" required value="{{$kategori->nama ?? ''}}">
    </div>

    <button type="submit" class="btn btn-primary mt-3">Submit</button>

</form>

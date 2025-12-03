<form method="POST">
@csrf

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" name="nama" class="form-control"
            value="{{ $kategori->nama ?? '' }}" required>
    </div>

    <div class="form-group mt-2">
        <label>Kode</label>
        <input type="text" name="kode" class="form-control"
            value="{{ $kategori->kode ?? '' }}" required>
    </div>

<button class="btn btn-primary mt-3">Submit</button>
</form>

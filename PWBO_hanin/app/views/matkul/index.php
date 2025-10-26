<div class="container mt-4">
    <div class="row">
        <div class="col-6">
            <!-- Button trigger modal -->
            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Tambah Data Matkul
            </button>
            <h3>Daftar Matkul</h3>
            <ul class="list-group">
                <?php foreach($data['matkul'] as $matkul) : ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= $matkul['nama_mk']; ?>
                        <a href="<?= BASEURL; ?>matkul/detail/<?= $matkul['id']; ?>" class="badge text-bg-primary text-decoration-none">
                            detail
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Data Matkul</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="<?= BASEURL; ?>matkul/tambah" method="post">
          <div class="mb-3">
              <label for="kode_mk" class="form-label">Kode Matkul</label>
              <input type="text" class="form-control" id="kode_mk" name="kode_mk" required>
          </div>
          <div class="mb-3">
              <label for="nama_mk" class="form-label">Nama Matkul</label>
              <input type="text" class="form-control" id="nama_mk" name="nama_mk" required>
          </div>
          <div class="mb-3">
              <label for="jns_mk" class="form-label">Jenis Matkul</label>
              <input type="text" class="form-control" id="jns_mk" name="jns_mk" required>
          </div>
          <div class="mb-3">
              <label for="sks" class="form-label">SKS</label>
              <input type="number" class="form-control" id="sks" name="sks" required>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Tambah Data</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
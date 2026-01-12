<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <?= $title ?>
      <small><?= $subtitle ?></small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?= base_url('admin/dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
      <li class="active"><?= $title ?></li>
    </ol>
  </section>

  <section class="content">
    <div class="box">
      <form class="form-horizontal" action="<?= base_url('admin/aplikasi/update') ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $aplikasi['id'] ?? '' ?>">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
        
        <div class="box-body">
          <div class="form-group">
            <label class="col-sm-2 control-label">Nama Aplikasi</label>
            <div class="col-sm-10">
              <input type="text" name="nama" class="form-control" value="<?= $aplikasi['nama'] ?? '' ?>" placeholder="Nama Aplikasi" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-2 control-label">Email</label>
            <div class="col-sm-10">
              <input type="email" name="email" class="form-control" value="<?= $aplikasi['email'] ?? '' ?>" placeholder="Email" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-2 control-label">No. Telephone</label>
            <div class="col-sm-10">
              <input type="number" name="telp" class="form-control" value="<?= $aplikasi['telp'] ?? '' ?>" placeholder="No. Telephone" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-2 control-label">Alamat</label>
            <div class="col-sm-10">
              <input type="text" name="alamat" class="form-control" value="<?= $aplikasi['alamat'] ?? '' ?>" placeholder="Alamat" required>
            </div>
          </div>
          <div class="form-group">
            <label class="col-sm-2 control-label">Logo <font color="red">*)</font></label>
            <div class="col-sm-10">
              <input type="file" name="logo" class="form-control-file"> <br>
              <?php if (!empty($aplikasi['logo'])): ?>
                <img src="<?= base_url('assets/logo/') . $aplikasi['logo'] ?>" alt="Logo Kosong" class="img-responsive" width="20%">
                <br>
                <a href="<?= base_url('admin/aplikasi/delete_logo/') . $aplikasi['id'] ?>" class="btn btn-danger btn-xs tombol-yakin" data-isidata="Ingin menghapus logo?">
                  <div class="fa fa-trash fa-sm"></div> Delete Logo
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="box-footer">
          <small><b><i><font color="red">*) Kosongkan jika tidak ingin diubah <br> NB : Logo yang bisa diupload yaitu berformat PNG, JPG dan JPEG ukuran maximal 5MB</font></i></b></small>
          <div class="pull-right">
            <button type="reset" class="btn btn-danger">
              <div class="fa fa-trash"></div> Reset
            </button>
            <button type="submit" class="btn btn-primary">
              <div class="fa fa-save"></div> Update
            </button>
          </div>
        </div>
      </form>
    </div>
  </section>
</div>

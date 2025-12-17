<?php
require_once "../config.php";

$idx = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data mahasiswa
$sql  = "SELECT * FROM mhs WHERE id = $idx";
$data = $db->query($sql);

// Proses simpan edit
if (isset($_POST['simpanEdit'])) {
    $nim    = $_POST['nim'];
    $nama   = $_POST['nama'];
    $gender = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $prodi  = $_POST['prodi'];

    $sqlUpdate = "UPDATE mhs SET
        nim='$nim',
        nama='$nama',
        gender='$gender',
        alamat='$alamat',
        prodi='$prodi'
        WHERE id = $idx";

    $hasil = $conn->query($sqlUpdate);

    if ($hasil) {
        echo "<div class='alert alert-success'>Data berhasil diedit!</div>";
    } else {
        echo "<div class='alert alert-danger'>Data gagal diedit!</div>";
    }
}
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-sm-6"><h3 class="mb-0">Edit Mahasiswa</h3></div>
              <!--end::Col-->
              <!--begin::Col-->
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Mahasiswa</li>
                </ol>
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <!--begin::Card Header-->
                  <div class="card-header">
                    <!--begin::Card Title-->
                    <h3 class="card-title">Dashboard Admin</h3>
                    <!--end::Card Title-->
                    <!--begin::Card Toolbar-->
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        title="Remove"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                    <!--end::Card Toolbar-->
                  </div>
                  <!--end::Card Header-->
                  <!--begin::Card Body-->
                  <div class="card-body">
                    <!--begin::Row-->
                    <div class="row">
                      <!--begin::Col-->
                      <div class="col-md-6">
                       
                        <form method="post" action="#">
<form method="post">
<table class="table table-bordered">
<?php
if ($data && $data->num_rows > 0) {
    $d = $data->fetch_assoc();

    $jkL = ($d['gender'] == "L") ? "checked" : "";
    $jkP = ($d['gender'] == "P") ? "checked" : "";
?>
<tr>
    <td>NIM</td>
    <td><input type="number" name="nim" value="<?= $d['nim'] ?>" class="form-control"></td>
</tr>

<tr>
    <td>Nama</td>
    <td><input type="text" name="nama" value="<?= $d['nama'] ?>" class="form-control"></td>
</tr>

<tr>
    <td>Jenis Kelamin</td>
    <td>
        <input type="radio" name="jk" value="L" <?= $jkL ?>> Laki-laki
        <input type="radio" name="jk" value="P" <?= $jkP ?>> Perempuan
    </td>
</tr>

<tr>
    <td>Alamat</td>
    <td>
        <textarea name="alamat" class="form-control"><?= $d['alamat'] ?></textarea>
    </td>
</tr>

<tr>
    <td>Prodi</td>
    <td>
        <select name="prodi" class="form-control">
            <option value="1" <?= ($d['prodi']==1)?'selected':'' ?>>Informatika</option>
            <option value="2" <?= ($d['prodi']==2)?'selected':'' ?>>Arsitektur</option>
            <option value="3" <?= ($d['prodi']==3)?'selected':'' ?>>Ilmu Lingkungan</option>
        </select>
    </td>
</tr>

<tr>
    <td></td>
    <td>
        <button type="submit" name="simpanEdit" class="btn btn-primary">
            Simpan Perubahan
        </button>
    </td>
</tr>

<?php } ?>
</table>
</form>



</table>
<a href="./?p=mhs" class="btn btn-secondary">Kembali</a>

</div>
</form>
                         
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        
      </main>
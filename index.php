
<?php
session_start();

// CLASS NILAI MAHASISWA
class NilaiMahasiswa {

    // Property private (Encapsulation)
    private $nim;
    private $nama;
    private $tugas;
    private $uts;
    private $uas;

    // Constructor
    public function __construct($nim, $nama, $tugas, $uts, $uas) {
        $this->nim = trim($nim);
        $this->nama = trim($nama);
        $this->tugas = (float) $tugas;
        $this->uts = (float) $uts;
        $this->uas = (float) $uas;
    }

    // Function validasi
    public function validasi() {

        if ($this->nim == "" || $this->nama == "") {
            return "NIM dan Nama wajib diisi!";
        }

        if (
            $this->tugas < 0 || $this->tugas > 100 ||
            $this->uts < 0 || $this->uts > 100 ||
            $this->uas < 0 || $this->uas > 100
        ) {
            return "Nilai harus antara 0 sampai 100!";
        }

        return "";
    }

    // Function menghitung nilai akhir
    public function hitungNilaiAkhir() {

        return ($this->tugas * 0.30) +
               ($this->uts * 0.30) +
               ($this->uas * 0.40);
    }

    // Function menentukan grade
    public function tentukanGrade() {

        $nilai = $this->hitungNilaiAkhir();

        switch (true) {

            case ($nilai >= 85):
                return "A";

            case ($nilai >= 75):
                return "B";

            case ($nilai >= 65):
                return "C";

            case ($nilai >= 50):
                return "D";

            default:
                return "E";
        }
    }

    // Function menentukan kelulusan
    public function tentukanStatus() {

        if ($this->hitungNilaiAkhir() >= 60) {
            return "Lulus";
        } else {
            return "Tidak Lulus";
        }
    }

    // Function mengambil data
    public function getData() {

        return [
            "nim" => $this->nim,
            "nama" => $this->nama,
            "tugas" => $this->tugas,
            "uts" => $this->uts,
            "uas" => $this->uas,
            "akhir" => $this->hitungNilaiAkhir(),
            "grade" => $this->tentukanGrade(),
            "status" => $this->tentukanStatus()
        ];
    }
}


// Menyiapkan session data
if (!isset($_SESSION["mahasiswa"])) {
    $_SESSION["mahasiswa"] = [];
}

$pesan = "";
$jenisPesan = "danger";


// PROSES SIMPAN DATA
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["simpan"])) {

    $mahasiswa = new NilaiMahasiswa(
        $_POST["nim"] ?? "",
        $_POST["nama"] ?? "",
        $_POST["tugas"] ?? 0,
        $_POST["uts"] ?? 0,
        $_POST["uas"] ?? 0
    );

    $error = $mahasiswa->validasi();

    if ($error == "") {

        $_SESSION["mahasiswa"][] = $mahasiswa->getData();

        $pesan = "Data berhasil disimpan!";
        $jenisPesan = "success";

    } else {

        $pesan = $error;
    }
}


// PROSES HAPUS DATA
if (isset($_GET["hapus"])) {

    $index = (int) $_GET["hapus"];

    if (isset($_SESSION["mahasiswa"][$index])) {

        unset($_SESSION["mahasiswa"][$index]);

        $_SESSION["mahasiswa"] =
            array_values($_SESSION["mahasiswa"]);

        header("Location: index.php");
        exit;
    }
}


// PROSES HAPUS SEMUA
if (isset($_POST["hapus_semua"])) {

    $_SESSION["mahasiswa"] = [];

    header("Location: index.php");
    exit;
}

$total = count($_SESSION["mahasiswa"]);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sistem Nilai Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background: #f3f6fb;
        }

        .navbar {
            background: #173b70;
        }

        .judul {
            color: #173b70;
            font-weight: bold;
        }

        .card {
            border: none;
            border-radius: 14px;
        }

        .btn-primary {
            background: #245a9b;
        }

        .angka {
            font-size: 28px;
            font-weight: bold;
            color: #173b70;
        }

        table thead {
            background: #eaf1fa;
        }

    </style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark mb-4">

    <div class="container">

        <span class="navbar-brand fw-bold">
            Sistem Nilai Mahasiswa
        </span>

        <span class="text-white">
            Pemrograman Web 2
        </span>

    </div>

</nav>


<div class="container pb-5">

    <h2 class="judul">
        Pengelolaan Nilai Mahasiswa
    </h2>

    <p class="text-secondary">
        Aplikasi pengolahan nilai mahasiswa secara otomatis.
    </p>


    <!-- PESAN -->
    <?php if ($pesan != ""): ?>

        <div class="alert alert-<?php echo $jenisPesan; ?>">
            <?php echo htmlspecialchars($pesan); ?>
        </div>

    <?php endif; ?>


    <!-- TOTAL MAHASISWA -->
    <div class="card shadow-sm p-3 mb-4">

        <div class="text-secondary">
            Total Mahasiswa
        </div>

        <div class="angka">
            <?php echo $total; ?>
        </div>

    </div>


    <!-- FORM INPUT -->
    <div class="card shadow-sm p-4 mb-4">

        <h5 class="judul mb-3">
            Input Data Mahasiswa
        </h5>

        <form method="POST">

            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">
                        NIM
                    </label>

                    <input type="text"
                           name="nim"
                           class="form-control"
                           placeholder="Masukkan NIM"
                           required>

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Nama Mahasiswa
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan Nama"
                           required>

                </div>


                <div class="col-md-4">

                    <label class="form-label">
                        Nilai Tugas
                    </label>

                    <input type="number"
                           name="tugas"
                           class="form-control"
                           min="0"
                           max="100"
                           step="0.01"
                           required>

                </div>


                <div class="col-md-4">

                    <label class="form-label">
                        Nilai UTS
                    </label>

                    <input type="number"
                           name="uts"
                           class="form-control"
                           min="0"
                           max="100"
                           step="0.01"
                           required>

                </div>


                <div class="col-md-4">

                    <label class="form-label">
                        Nilai UAS
                    </label>

                    <input type="number"
                           name="uas"
                           class="form-control"
                           min="0"
                           max="100"
                           step="0.01"
                           required>

                </div>


                <div class="col-12">

                    <button type="submit"
                            name="simpan"
                            class="btn btn-primary">

                        Simpan Data

                    </button>

                </div>

            </div>

        </form>

    </div>


    <!-- TABEL DATA -->
    <div class="card shadow-sm p-4">

        <div class="d-flex justify-content-between mb-3">

            <h5 class="judul">
                Daftar Nilai Mahasiswa
            </h5>

            <?php if ($total > 0): ?>

                <form method="POST"
                      onsubmit="return confirm('Hapus semua data?')">

                    <button type="submit"
                            name="hapus_semua"
                            class="btn btn-outline-danger btn-sm">

                        Hapus Semua

                    </button>

                </form>

            <?php endif; ?>

        </div>


        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Grade</th>
                        <th>Status</th>
                        <th>Aksi</th>

                    </tr>

                </thead>


                <tbody>

                <?php if ($total > 0): ?>

                    <?php
                    $no = 1;

                    foreach ($_SESSION["mahasiswa"] as $index => $data):
                    ?>

                    <tr>

                        <td>
                            <?php echo $no++; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data["nim"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($data["nama"]); ?>
                        </td>

                        <td>
                            <?php echo $data["tugas"]; ?>
                        </td>

                        <td>
                            <?php echo $data["uts"]; ?>
                        </td>

                        <td>
                            <?php echo $data["uas"]; ?>
                        </td>

                        <td>
                            <b>
                                <?php echo number_format($data["akhir"], 2); ?>
                            </b>
                        </td>

                        <td>
                            <?php echo $data["grade"]; ?>
                        </td>

                        <td>

                            <?php if ($data["status"] == "Lulus"): ?>

                                <span class="badge bg-success">
                                    Lulus
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    Tidak Lulus
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <a href="index.php?hapus=<?php echo $index; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus data ini?')">

                                Hapus

                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="10"
                            class="text-center text-secondary">

                            Belum ada data mahasiswa.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

        <small class="text-secondary">
            Data disimpan sementara menggunakan PHP Session.
        </small>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

</body>

</html>

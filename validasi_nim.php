<?php

function cekNimGanda($nim, $daftarMahasiswa) {
    foreach ($daftarMahasiswa as $data) {
        if ($data["nim"] == trim($nim)) {
            return true;
        }
    }

    return false;
}

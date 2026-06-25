<!DOCTYPE html>

<html>
<head>
    <title>Program MBG Hendriadi</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body{
        background:#f4f6f9;
    }

    .sidebar{
        height:100vh;
        background:#0d6efd;
        color:white;
        padding:20px;
    }

    .sidebar a{
        display:block;
        color:white;
        text-decoration:none;
        padding:10px;
        margin-bottom:10px;
        border-radius:10px;
    }

    .sidebar a:hover{
        background:white;
        color:#0d6efd;
    }
</style>


</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">


<h3>MBG</h3>

<hr>

<a href="/">Dashboard</a>
<a href="/program">Program</a>
<a href="/galeri">Galeri</a>
<a href="/kontak">Kontak</a>


</div>

<div class="col-md-10">


<div class="p-4">

    <h2 class="mb-4">
        Data Program MBG
    </h2>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>
                        <th>No</th>
                        <th>Program</th>
                        <th>Sasaran</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>Sarapan Bergizi</td>
                        <td>SD</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Susu Gratis</td>
                        <td>SMP</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Makan Siang Sehat</td>
                        <td>SMA</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Pemberian Buah</td>
                        <td>Semua Jenjang</td>
                        <td><span class="badge bg-warning">Berjalan</span></td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>


</div>

</div>

</div>

</body>
</html>
<?php /**PATH C:\mbg-hendriadi\resources\views/program.blade.php ENDPATH**/ ?>
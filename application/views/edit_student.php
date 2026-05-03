<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <title>JD School — Edit Student</title>
</head>
<body>
    <div class="container" style="margin-top: 80px;">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-warning font-weight-bold">
                        EDIT STUDENT
                    </div>
                    <div class="card-body">
                        <form action="<?php echo base_url() ?>index.php/student/update" method="POST">
                            <input type="hidden" name="id" value="<?php echo $student->id ?>">
                            <div class="form-group">
                                <label>NISN</label>
                                <input type="text" name="nisn" placeholder="Masukkan NISN Siswa" class="form-control" value="<?php echo $student->nisn ?>">
                            </div>
                            <div class="form-group">
                                <label>NAMA</label>
                                <input type="text" name="name" placeholder="Masukkan Nama Siswa" class="form-control" value="<?php echo $student->name ?>">
                            </div>
                            <div class="form-group">
                                <label>ALAMAT</label>
                                <textarea class="form-control" name="address" placeholder="Masukkan Alamat Siswa" rows="4"><?php echo $student->address ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="<?php echo base_url() ?>index.php/student" class="btn btn-secondary">
                                    ← Kembali
                                </a>

                                <div>
                                    <button type="reset" class="btn btn-danger mr-2">
                                        Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary px-4">
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>
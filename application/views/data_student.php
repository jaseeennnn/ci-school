<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="//cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <title>JD School — Data Student</title>
</head>
<body>
    <div class="container" style="margin-top: 80px;">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        DATA STUDENT
                    </div>
                    <div class="card-body">
                        <a href="<?php echo base_url() ?>index.php/student/create" class="btn btn-md btn-success" style="margin-bottom: 10px;">ADD STUDENT</a>
                        <table class="table table-bordered" id="myTable">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th scope="col">NO.</th>
                                    <th scope="col">NISN</th>
                                    <th scope="col">NAME</th>
                                    <th scope="col">ADDRESS</th>
                                    <th scope="col">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $no = 1;
                                    foreach($students as $student){
                                ?>

                                <tr>
                                    <td><?php echo $no++ ?></td>
                                    <td><?php echo $student->nisn ?></td>
                                    <td><?php echo $student->name ?></td>
                                    <td><?php echo $student->address ?></td>
                                    <td class="text-center">
                                        <a href="<?php echo base_url() ?>index.php/student/edit/<?php echo $student->id ?>" class="btn btn-sm btn-warning">EDIT</a>
                                        <a href="<?php echo base_url() ?>index.php/student/destroy/<?php echo $student->id ?>" class="btn btn-sm btn-danger">DELETE</a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>    

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    <script src="//cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#myTable').DataTable();
        })
    </script>
</body>
</html>
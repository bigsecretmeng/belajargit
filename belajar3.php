<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
   
<body>
    <div class="container">
        <form action="aksi-belajar3.php" method="post">

            <label for="exampleInputEmail1">Nama Pelanggan</label>
            <input type="text" class="form-control" name="nama" aria-describedby="emailHelp">

            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>

            <div class="from-group">
                <label for="exampleInputPassword1">jumlah pemakaian</label>
                <input type="number" class="form-control" name="jumlah" id="exampleInputPassword1">
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>

        </form>
    </div>
</body>
</html>

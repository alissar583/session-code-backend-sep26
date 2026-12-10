<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>name</label>
        <input type="name" name= "name">

        <label>image</label>
        <input type="file" name="image">
        
        <button type = 'submit'>submit</button>
    </form>
</body>

</html>

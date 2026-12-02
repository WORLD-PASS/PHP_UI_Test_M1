<?php
include "db.php";
   $result=$conn->query('select * from menu');

if(isset($_GET["id"])){
    $id=$_GET["id"];
    $sql=$conn->prepare('select * from menu where id=?');
    $sql->bind_param('i',$id);
    $sql->execute();
    $menu=$sql->get_result()->fetch_assoc();
}
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $dish_name =$_POST['d_name'];
    $category =$_POST['category'];
    $food_type =$_POST['food_type'];
    $price=$_POST['price'];
    $availabe_date=$_POST['availabe_date'];
    $description=$_POST['description'];
    $sql=$conn->prepare('insert into menu(dish_name,category,food_type,price,availabe_date,description)values(?,?,?,?,?,?)');
    $sql->bind_param('sssdss',$dish_name,$category,$food_type,$price,$availabe_date,$description);
    if($sql->execute()){
        header('location:dashboard.php');
    }
    else{
        echo"error";
    }
}

?>

<html lang="en" data-bs-theme="dark">
    <head>
        <title>Update</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
            <h3 class="text-center">Insert the Dishes</h3>
        </header>
        <main>
        <div
            class="container border col-4 shadow"
        >
           <form action="" method="post">
            bs5-form-in
           <div class="mb-3">
            <label for="" class="form-label">Dish Name</label>
            <input
                type="text"
                class="form-control"
                name="d_name"
                id=""
                aria-describedby="helpId"
                placeholder=""
                value="<?= $menu['dish_name'] ?>"

            />
            
           </div>
           <div class="mb-3">
            <label for="" class="form-label">category</label>
            <input
                type="text"
                class="form-control"
                name="category"
                id=""
                aria-describedby="helpId"
                placeholder=""
                value="<?= $menu['category'] ?>"

            />
            
           </div>
           
            <div class="mb-3">
                <label for="" class="form-label">Food Type</label>
                <select
                    class="form-select form-select-lg"
                    name="food_type"
                    id=""
                value="<?= $menu['food_type'] ?>"
                >
                    <option value="veg">veg</option>
                    <option value="non-veg">non-veg</option>
                </select>
            
            
           </div>
           <div class="mb-3">
            <label for="" class="form-label">Price</label>
            <input
                type="number"
                class="form-control"
                name="price"
                id=""
                aria-describedby="helpId"
                placeholder=""
                value="<?= $menu['price'] ?>"
            />
            
           </div>
           <div class="mb-3">
            <label for="" class="form-label">Date</label>
            <input
                type="date"
                class="form-control"
                name="availabe_date"
                id=""
                aria-describedby="helpId"
                placeholder=""
                value="<?= $menu['availabe_date'] ?>"
            />
            
           </div>
           Description: 
           <div class="mb-3">
            <label for="" class="form-label"></label>
            <textarea class="form-control" name="description" id="" rows="3"
                            value="<?= $descriptions ?>"

            ></textarea>
           </div>
           <button
            type="submit"
            class="btn btn-primary "
           >
            Submit
           </button>
           
           </form>
           
           
        </div>
        
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
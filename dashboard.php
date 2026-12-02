<?php
include 'db.php';
$result=$conn->query('select * from menu');

?>

<!doctype html>
<html lang="en" data-bs-theme="dark">
    <head>
        <title>Dashboard</title>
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
            
            <nav
                class="navbar navbar-expand-sm navbar-light bg-black"
            >
                <div class="container">
                    <a class="navbar-brand rounded length:20px height:40px shadow" href="dashboard.php">BISTRO RESTRO</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >

                                   </li> 
                                    <span class="visually-hidden">(current)</span></a
                                >   <div> <h3>Hello,<i><?php echo $_SESSION['name']?></i></h3></div>

                                <a style="text-align:right;" class="nav-link active" href="insert.php" aria-current="page" 
                                    >Menu
                                    <span class="visually-hidden">(current)</span></a  >
                            
                            <?php echo "    ";?>

                            <!-- <li class="nav-item dropdown">
                                <a
                                    class="nav-link dropdown-toggle"
                                    href="#"
                                    id="dropdownId"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false"
                                    >Dropdown</a
                                >
                                <div
                                    class="dropdown-menu"
                                    aria-labelledby="dropdownId"
                                >
                                    <a class="dropdown-item" href="#"
                                        >Action 1</a
                                    >
                                    <a class="dropdown-item" href="#"
                                        >Action 2</a
                                    >
                                </div>
                            </li> -->
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                           
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                             EXCEL 
                            </button>
                            <button
                                class="btn btn-outline-danger my-2 my-sm-0"
                                type="submit"
                            >
                                LogOut
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <div
                class="container"
               >
               <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="0"
                        class="active"
                        aria-current="true"
                        aria-label="First slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="1"
                        aria-label="Second slide"
                    ></li>
                    <li
                        data-bs-target="#carouselId"
                        data-bs-slide-to="2"
                        aria-label="Third slide"
                    ></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img
                            src="https://imgs.search.brave.com/wRAtL06svIyd4HhDHxMjozp4bc6TIKGCH0kLzVwvDQ8/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly90aHVt/YnMuZHJlYW1zdGlt/ZS5jb20vYi9mZXN0/aXZlLWRpc3BsYXkt/dGFuZG9vcmktY2hp/Y2tlbi1zZXJ2ZWQt/c2lsdmVyLXBsYXR0/ZXItY29sb3JmdWwt/c3ByaW5rbGluZy1o/ZXJicy1lcy1maWVy/eS1yZWQtc3Rhci1t/ZWFsLTMxNzI1OTg1/OC5qcGc"
                            class="w-60 d-block h-30"
                            alt="First slide"
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://imgs.search.brave.com/jR-Wbm7dLRTyD60LoPUhONvZeF5XSKtRp9kaWIezTm8/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zdC5k/ZXBvc2l0cGhvdG9z/LmNvbS8xNjkyMzQz/LzU1NzA5L2kvNDUw/L2RlcG9zaXRwaG90/b3NfNTU3MDkwNTY0/LXN0b2NrLXBob3Rv/LWhvbWVtYWRlLWxl/bnQtZmlzaC1mcnkt/ZnJlbmNoLmpwZw"
                            class="w-60 d-block h-30"
                            alt="Second slide"
                        />
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://imgs.search.brave.com/G_9METiGBHzePLPLDEUlNdt-ynBwshRWjCPhKB4mbM4/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9zdGF0/aWMudmVjdGVlenku/Y29tL3N5c3RlbS9y/ZXNvdXJjZXMvdGh1/bWJuYWlscy8wNTcv/NzcxLzgxNy9zbWFs/bC90cmFkaXRpb25h/bC1lbmdsaXNoLWZp/c2gtYW5kLWNoaXBz/LXdpdGgtZGVlcC1m/cmllZC1iYXR0ZXJl/ZC1maXNoLWNydW5j/aHktZnJpZXMtYW5k/LWZyZXNoLWxlbW9u/LWdhcm5pc2gtcG5n/LnBuZw"
                            class="w-60  d-block h-30" 
                            alt="Third slide"
                        />
                    </div>
                </div>
                <button
                    class="carousel-control-prev"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="prev"
                >
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button
                    class="carousel-control-next"
                    type="button"
                    data-bs-target="#carouselId"
                    data-bs-slide="next"
                >
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
               </div>
               
            </div>
            
             <div
                class="table-responsive"
                >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            
                            <th scope="col">sr.no</th>
                             <th scope="col">Dish</th>

                            <th scope="col">Category</th>
                            <th scope="col">Type</th>
                            <th scope="col">Price</th>
                            <th scope="col">Avilability till</th>
                            <th scope="col">Description</th>
                                                        <th scope="col">Update</th>
                                                                                    <th scope="col">/ Delete</th>


                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=$result->fetch_assoc()){ ?>
                        <tr class="">
                            <td scope="row"><?php echo $row['id'] ?></td>
                             <td><?php echo $row['dish_name']?></td>
                              <td><?php echo $row['category']?></td>
                               <td><?php echo $row['food_type']?></td>
                                <td><?php echo $row['price']?></td>
                                 <td><?php echo $row['availabe_date']?></td>
                                  <td><?php echo $row['description']?></td>
                                   <td><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="update.php?id=<?= $row['id'] ?>"
                                    role="button"
                                    >Update</a
                                   >
                                   </td>
                                   <td><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="delete.php?id=<?=$row['id']?>"
                                    role="button"
                                    >Delete</a
                                   >
                                   </td>
                            
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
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

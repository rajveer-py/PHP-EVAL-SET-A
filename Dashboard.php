
<?php
session_start();
include 'db.php';


$result=$conn->query("select *from plants");
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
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
        </header>
        <main>
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Green leaf</a>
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
                                <a class="nav-link active" href="insert.php" aria-current="page"
                                    >Add plant
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Link</a>
                            </li>
                            <li class="nav-item dropdown">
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
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                            
                        </form>
                           <form class="d-flex my-2 my-lg-0" action="pdf.php">
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Genrate pdf
                            </button>
                            
                        </form>
                           <form class="d-flex my-2 my-lg-0" action="excel.php">
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                genrate excel
                            </button>
                            
                        </form>
                    </div>
                </div>
            </nav>

            <!-- Flexbox container for aligning the toasts -->
            <div
                aria-live="polite"
                aria-atomic="true"
                class="d-flex justify-content-center align-items-center"
                style="min-height: 200px"
            >
                <!-- Then put toasts within -->
                <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header">
                        <img
                            src="https://via.placeholder.com/20"
                            class="rounded me-2"
                            alt="Bootstrap"
                        />
                        <strong class="me-auto">Welcome <?php echo $_SESSION['fullname']?> </strong>
                        <small>11 mins ago</small>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="toast"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="toast-body">
                        Welcome to green leaf
                    </div>
                </div>
            </div>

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
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTCanY522nYmXiVT2bQVaGyIuvNB4FVqYSL78BZ-SpgLw&s=10"
                            class="w-100 d-block"
                            alt="First slide"
                            style="height: 300px;object-fit:contain"
            
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Title</h3>
                            <p>Description</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRckrqnqjPGDHALNanyNtZ1ofZu9IbAZTo--DyuwVA36Q&s=10"
                            class="w-100 d-block"
                            alt="Second slide"
                            style="height: 300px;object-fit:contain"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Title</h3>
                            <p>Description</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR-41qv1ZtUE3aj5E16yKFopHAFajZUAvB6emmQOPyKSQ&s=10"
                            class="w-100 d-block"
                            alt="Third slide"
                            style="height: 300px;object-fit:contain"
                        />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Title</h3>
                            <p>Description</p>
                        </div>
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

            <br>
            <br>

            <div
                class="table-responsive"
            >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <th scope="col">Plant name</th>
                            <th scope="col">biological name</th>
                            <th scope="col">Category</th>
                            <th scope="col">Selling price</th>
                            <th scope="col"> quantity </th>
                            <th scope="col">sunlight requirement</th>
                            <th scope="col">watering frequency</th>
                            <th scope="col">Supplier email</th>
                            <th scope="col">Added date</th>
                            <th scope="col">Edit</th>
                            <th scope="col">Delete</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while($row=$result->fetch_assoc()) { ?>
                        <tr class="">
                            <td><?php echo['p_name']?></td>
                            <td><?php echo['b_name']?></td>
                            <td><?php echo['p_category']?></td>
                            <td><?php echo['price']?></td>
                            <td><?php echo['quantity']?></td>
                            <td><?php echo['sunrequire']?></td>
                            <td><?php echo['waterfreq']?></td>
                            <td><?php echo['email']?></td>
                            <td><?php echo['date']?></td>
                            <td><a href="Edit.php">Edit</a></td>
                            <td><a href="delete.php">delete</a></td>
                            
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

          <script>
                const toastEl = document.querySelector(".toast");
                const toast = new bootstrap.Toast(toastEl);
                toast.show();
            </script>
            
    </body>
</html>

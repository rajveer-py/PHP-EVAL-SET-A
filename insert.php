<?php
include 'db.php';


if($_SERVER['REQUEST_METHOD']=='POST')
    {
        $p_name=$_POST['p_name'];
        $b_name=$_POST['b_name'];
        $p_category=$_POST['p_category'];
        $price=$_POST['price'];
        $quantity=$_POST['quantity'];
        $sunrequire=$_POST['sunrequire'];
        $waterfreq=$_POST['waterfreq'];
        $email=$_POST['email'];
        $date=$_POST['date'];

        $sql=$conn->prepare("insert into plants values(?,?,?,?,?,?,?,?,?)");
        $sql->bind_param('sssiisssi',$p_name,$b_name,$p_category,$price,$quantity,$sunrequire,$waterfreq,$email,$date);

        if($sql->execute())
            {
                echo"Data inserted";
            }
            else
                {
                    echo"Not inserted";

                }
    
    }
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
                <h3 class=text-center>Add Plants</h3>
                <div
                    class="container col-6"
                >
                <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Plant name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="p_name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Biological Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="b_name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Category</label>
                    <input
                        type="text"
                        class="form-control"
                        name="p_category"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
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
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">quantity</label>
                    <input
                        type="number"
                        class="form-control"
                        name="quantity"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">sun require</label>
                    <input
                        type="text"
                        class="form-control"
                        name="sunrequire"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">water freq</label>
                    <input
                        type="text"
                        class="form-control"
                        name="waterfreq"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="emailHelpId"
                        placeholder="abc@mail.com"
                    />
                    <small id="emailHelpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Date</label>
                    <input
                        type="date"
                        class="form-control"
                        name="date"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    <small id="helpId" class="form-text text-body-secondary"
                        >Help text</small
                    >
                </div>
                
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Submit
                </button>
                
                
                </div>

                </form>
                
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
    
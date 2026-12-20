<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD']=='POST')
    {
        $p_name=$_POST['p_name'];
        $price=$_POST['price'];
        $sql=$conn->prepare("update plants set price=? where p_name=?");
        $sql->bind_param('si',$price,$p_name);

        if($sql->execute())
            {
                echo"data updated";
            }
            else
                {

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
                <h3 class=text-center>Update the Plants</h3>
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

                
                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Submit
                </button>
                
                
                </div>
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
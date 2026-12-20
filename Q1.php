<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD']=='POST')
    {
        $fullname=$_POST['fullname'];
        $email=$_POST['email'];
        $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
        $phoneno=$_POST['phoneno'];
        $DOB=$_POST['DOB'];
        $address=$_POST['address'];
        $city=$_POST['city'];
        $accounttype=$_POST['accounttype'];
        $prefcontact=$_POST['prefcontact'];

        $sql=$conn->prepare("insert into user values(?,?,?,?,?,?,?,?,?)");
        $sql->bind_param('sssiissss',$fullname,$email,$password,$phoneno,$DOB,$address,$city,$accounttype,$prefcontact);

        if($sql->execute())
            {
                header('location:login.php');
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
                <h3 class=text-center>Register</h3>

                <div
                    class="container col-6 "
                >
                    <form action="" method="post">
                        <div class="mb-3">
                            <label for="" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                name="fullname"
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
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                name="password"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Phoneno</label>
                            <input
                                type="text"
                                class="form-control"
                                name="phoneno"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Dob</label>
                            <input
                                type="Date"
                                class="form-control"
                                name="DOB"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Address</label>
                            <input
                                type="text"
                                class="form-control"
                                name="address"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                            <small id="helpId" class="form-text text-body-secondary"
                                >Help text</small
                            >
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">City</label>
                            <select
                                class="form-select form-select-lg"
                                name="city"
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="">New Delhi</option>
                                <option value="">Istanbul</option>
                                <option value="">Jakarta</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">Accounttype</label>
                            <select
                                class="form-select form-select-lg"
                                name="accounttype"
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="Joint">Joint</option>
                                <option value="fixed">fixed</option>
                                
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label">prefcontact</label>
                            <select
                                class="form-select form-select-lg"
                                name="prefcontact"
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="Mom">Mom</option>
                                <option value="father">father</option>
                                <option value="brother">brother</option>
                            </select>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary"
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
    
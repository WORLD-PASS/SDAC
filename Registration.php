<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = password_hash($_POST["pass"],PASSWORD_BCRYPT);
        $mobile = $_POST["mobile"];
        $gender = $_POST["gender"];
        $city = $_POST["city"];
        $department = $_POST["department"];

        $sql = $conn->prepare("insert into users(name,email,password,mobile,gender,city,department) values (?,?,?,?,?,?,?)");
        $sql->bind_param('sssisss',$name,$email,$password,$mobile,$gender,$city,$department);

        if($sql->execute()){
            echo "Registered...";
            // header("Location:login.php");
        }
        else{
            echo "error";
        }

}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Register with us</title>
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
        <main>
           
                <div
                    class="container col-5 border rounded shadow my-4 py-3 "
                >
                    <h3 class="text-center">Register with us</h3>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="" class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                name="name"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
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
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Password</label>
                            <input
                                type="password"
                                class="form-control"
                                name="pass"
                                id=""
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Mobile</label>
                            <input
                                type="number"
                                class="form-control"
                                name="mobile"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">Gender</label>
                            <input
                                type="text"
                                class="form-control"
                                name="gender"
                                id=""aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                         <div class="mb-3">
                            <label for="" class="form-label">City</label>
                            <input
                                type="text"
                                class="form-control"
                                name="city"
                                id=""
                                aria-describedby="helpId"
                                placeholder=""
                            />
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">Department</label>
                            <select
                                class="form-select form-select-lg"
                                name="department"
                                id=""
                            >
                                <option selected>Select one</option>
                                <option value="IT">IT</option>
                                <option value="HR">HR</option>
                                <option value="Accounts">Accounts</option>
                                <option value="Sales">Sales</option>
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
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
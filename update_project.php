<?php

include 'db.php';

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $id = $_POST["id"];
    $name = $_POST["name"];
    $description = $_POST["desc"];
    $status = $_POST["status"];
    $startdate = $_POST["start"];
    $enddate = $_POST["end"];

    $sql = $conn->prepare("update project set project_name=?,project_description=?,status=?,start_date=?,end_date=? where id=?");
    $sql->bind_param('sssssi',$name,$description,$status,$startdate,$enddate,$id);
    if($sql->execute()){
        header("Location:dashboard.php");
    }
    else{
        echo "<script>alert('Add Failed')</script>";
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
           

            <h3 class="text-center py-3">Update Project</h3>

           <div class="container col-5 py-3 border rounded shadow">
                <form action="" method="POST">

                <div class="mb-3">
                    <label for="" class="form-label">Project ID</label>
                    <input
                        type="text"
                        class="form-control"
                        name="id"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                
                
                <div class="mb-3">
                    <label for="" class="form-label">Project Name</label>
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
                    <label for="" class="form-label">Project Description</label>
                    <input
                        type="text"
                        class="form-control"
                        name="desc"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Status</label>
                    <input
                        type="text"
                        class="form-control"
                        name="status"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Start Date</label>
                    <input
                        type="text"
                        class="form-control"
                        name="start"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">End Date</label>
                    <input
                        type="text"
                        class="form-control"
                        name="end"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                
                <div
                    class="container text-center"
                >
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                </div>
                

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

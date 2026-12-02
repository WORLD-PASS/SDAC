<?php

include 'db.php';

$result = $conn->query("select * from project");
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
            <nav
                class="navbar navbar-expand-sm navbar-dark bg-black"
            >
                <div class="container">
                    <a class="navbar-brand" >PROJECT MANAGEMENT SYSTEM</a>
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
                                <h3 class="text-white">Hello <?= $_SESSION["name"] ?></h3>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="add_project.php">Add Project</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="update_project.php">Update Project</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="delete_project.php">Delete Project</a>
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
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <h3 class="text-center py-4">Project Details</h3>
                        <div
                class="container py-3 "
            >
                <div class="table-responsive">
                <table
                    class="table table-primary table-bordered table-striped shadow"
                >
                    <thead>
                        <tr class="table-danger">
                            <th scope="col">ID</th>
                            <th scope="col">Project Name</th>
                            <th scope="col">Project Description</th>
                            <th scope="col">Status</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()){ ?>
                        <tr class="table-success">
                            <td scope="row"><?php echo $row["id"] ?></td>
                            <td><?php echo $row["project_name"] ?></td>
                            <td><?php echo $row["project_description"] ?></td>
                            <td><?php echo $row["status"] ?></td>
                            <td><?php echo $row["start_date"] ?></td>
                            <td><?php echo $row["end_date"] ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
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

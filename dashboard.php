<?php
include "db.php";
$result=$conn->query('select * from employees');
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name =$_POST['name'];
    $email =$_POST['email'];
    $mobile =$_POST['mobile'];
    $designation=$_POST['design'];
    $dept=$_POST['dept'];
    $salary=$_POST['salary'];
    $dob=$_POST['dob'];
    $sql=$conn->prepare('insert into emp3(ename,email,mobile,designation,dept,salary,dob)values(?,?,?,?,?,?,?)');
    $sql->bind_param('ssissdi',$name,$email,$mobile,$designation,$dept,$salary,$dob);
    if($sql->execute()){
        header('location:dashboard.php');
    }
    else{
        echo"error";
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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <h3>Emp Managemant Module</h3>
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
                                <h3>Hello,<?php echo $_SESSION['name']?></h3>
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
            <h3> Insert the Data</h3>

            <div
                class="container"
            >
               <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label"> Employee Name</label>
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
                        type="text"
                        class="form-control"
                        name="email"
                        id=""
                        aria-describedby="helpId"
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
                    <label for="" class="form-label">Designation</label>
                    <input
                        type="text"
                        class="form-control"
                        name="design"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Department</label>
                    <input
                        type="text"
                        class="form-control"
                        name="dept"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Salary</label>
                    <input
                        type="salary"
                        class="form-control"
                        name="salary"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">DOB</label>
                    <input
                        type="number"
                        class="form-control"
                        name="dob"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                   
                </div>
               <button
                type="submit"
                class="btn btn-primary"
               >
                Submit
               </button>  
               </form>
            </div>

            <div
                class="table-responsive"
            >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            
                            <th scope="col">Employee ID</th>
                             <th scope="col">Employee Name</th>

                            <th scope="col">Email</th>
                            <th scope="col">Mobile</th>
                            <th scope="col">Designation</th>
                            <th scope="col">Department</th>
                            <th scope="col">Salary</th>
                            <th scope="col">Date of Joining</th>
                            <th scope="col">Action</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=$result->fetch_assoc()){ ?>
                        <tr class="">
                            <td scope="row"><?php echo $row['eid'] ?></td>
                            <td><?php echo $row['ename']?></td>
                             <td><?php echo $row['email']?></td>
                             <td><?php echo $row['mobile']?></td>
                               <td><?php echo $row['designation']?></td>
                                <td><?php echo $row['dept']?></td>
                                 <td><?php echo $row['salary']?></td>
                                  <td><?php echo $row['dob']?></td>
                                   <td><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="edit.php?id=<?= $row['eid'] ?>"
                                    role="button"
                                    >Edit</a
                                   >
                                   </td>
                                   <td><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="delete.php?id=<?=$row['eid']?>"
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
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];
    $contact = $_POST["contact"];
    $location = $_POST["location"];

    $sql = $conn -> prepare("INSERT INTO register(username,password,contact,location) VALUES (?,?,?,?)");

    $sql -> bind_param("ssds",$username,$password,$contact,$location);

    if ($sql->execute()) {
        echo "Data inserted successfully";
    } else {
        echo "Error: " . $sql->error;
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
            <div
                class="container my-5 col-5 shadow"
            >
            <h3 align = "Center">Register</h3>
               <form action="" method = "POST">

               Username
               <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="username"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">enter your username</label>
               </div>

                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name="password"
                        id=""
                        placeholder="enter your password"
                    />
                </div>
                
                Contact Number
                <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="contact"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">enter your mobile number</label>
               </div>

               Location
                <div class="form-floating mb-3">
                <input
                    type="text"
                    class="form-control"
                    name="location"
                    id="formId1"
                    placeholder=""
                />
                <label for="formId1">enter your location</label>
               </div>

               <div align = "center">
               <button
                type="submit"
                class="btn btn-primary my-2"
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

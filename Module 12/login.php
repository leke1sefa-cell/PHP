<?php include_once('header.php'); ?>

<div class="d-flex justify-content-center align-items-center  vh-100 bg-lightblue">
    <form action="" method="post" class="w-25">
        <h1 class="h3 mb-3 fw-normal">Please Log in</h1>

         <label for="inputUsername">Username:</label>
         <input type="text"id="inputUsernamme" name="inputUsername" class="form-control mb-3" placeholder="Username">
         <label for="inpuPassword">Password:</label>
         <input type="password"id="inputPassword" name="inputPassword" class="form-control mb-3" placeholder="Password">

         <button type="submit" class="btn btn-primary btn-lg" name="submit">Log in</button>

         <small>Don't have an account ?<a href ="signup.php">Sign up</a></small>



    </form>




</div>

<?php include_once('footer.php'); ?>
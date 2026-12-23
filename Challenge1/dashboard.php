
<?php

include_once('connection.php');


if(!isset($_SESSION['username'])){
    header('Location:login.php');
    exit;
}


$sql="select * from users";
$getproduktet=$conn->prepare($sql);
$getproduktet->execute();
$produktet=$getproduktet->fetchAll();
?>

<?php include('header.php');?>

<nav class="navbar navbar-dark bg-dark p-3">
    <a href="dashboard.php" class="navbar-brand">Welcome, <?php echo $_SESSION['username']; ?></a>
    <a href="logout.php" class="text-white">LOGOUT</a>

</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 bg-light">

            <ul class="nav flex-column">
                <li>
                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                </li>
                <li>
                    <a href="index.php" class="nav-link">ADD User</a>
                </li>

            </ul>
        </div>


        <div class="col-md-10 p-3">
            
            <h2>Users</h2>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Username</th>
                  

                </tr>

                <?php foreach($produktet as $produkti){?>

                    <tr>
                        <td> <?php echo $produkti['id']; ?> </td>
                        <td><?php echo $produkti['title'];?> </td>
                        <td><?php echo $produkti['description'];?> </td>
                        <td><?php echo $produkti['quantity'];?> </td>
                        <td><?php echo $produkti['price'];?> </td>
                        <td>
                            <a class="btn btn-primary"  href="edit.php?id=<?php echo $produkti['id'];?>">Update </a>
                            <a class="btn btn-danger" href="delete.php?id=<?php echo $produkti['id'];?> "onclick="return confirm('delete this user ?')">Delete</a>
                        </td> 
                    </tr>
                <?php } ?>

            </table>

            <br>
            <a href="index.php">Add User</a>


        </div>

    </div>

</div>

<?php include('header.php');?>
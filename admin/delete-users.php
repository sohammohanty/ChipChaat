<?php 

    //Include constants.php file here
    include('../config/constants.php');
    require __DIR__ . '/partials/login-check.php';

    // 1. get the ID of Admin to be deleted
    $id = (int)($_GET['id'] ?? 0);

    //2. Create SQL Query to Delete Admin
    $sql = "DELETE FROM users WHERE id=$id";

    //Execute the Query
    $res = mysqli_query($conn, $sql);

    // Check whether the query executed successfully or not
    if($res==true)
    {
        //Query Executed Successully and Admin Deleted
        //echo "Admin Deleted";
        //Create SEssion Variable to Display Message
        $_SESSION['delete'] = "<div class='success'>User Deleted Successfully.</div>";
        //Redirect to Manage Admin Page
        header('location:'.SITEURL.'admin/manage-users.php'); exit;
    }
    else
    {
        //Failed to Delete Admin
        //echo "Failed to Delete Admin";

        $_SESSION['delete'] = "<div class='error'>Failed to Delete User. Try Again Later.</div>";
        header('location:'.SITEURL.'admin/manage-users.php'); exit;
    }

    //3. Redirect to Manage Admin page with message (success/error)

?>
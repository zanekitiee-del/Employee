<?php

error_reporting(E_ALL);
ini_set ('display error', 1);

require 'Employee.php';

$employee = new Employee;

if (isset($_POST['action'])) { 

    if ($_POST['action'] == 'store') { 

        $fullname = $_POST['fullname'];
        $address = $_POST['address'];

        $employee->store($fullname, $address); 
        exit;
    }

}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Magement System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <form id="employeeForm">
            <h3>Employee's Data</h3>

            <input type="text" placeholder="Full Name" class="form-control mb-2" id="fullname">
            <input type="text" placeholder="Address" class="form-control mb-2" id="address">

            <button class="btn btn-primary w-100">Saved</button>
        </form>
    </div>

    <script src=https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js></script>

    <script>
$("#employeeForm").on("submit", function(e) {
    e.preventDefault();

    var fullname = $("#fullname").val();
    var address = $("#address").val();

    
    $.ajax({
        url: "index.php",
        type: "POST",
        data: {
            action: 'store', 
            fullname: fullname,
            address: address,
        },
        success: function(response) {
            
            if (response == "saved") {
                alert("Student saved successful ly!");
            } else {
                alert(response); 
            }
        },
        error: function (xhr) {
            alert('Server Error' + xhr.responseText);
        }
    })

})
    </script>
</body>
</html>
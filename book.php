<?php
    include('connect.php');
    $dbName = 'bishoftu_travel';
    mysqli_select_db($con, $dbName);

    // --- Part 1: Form Booking ---
    if(isset($_POST['send'])){
        $name    = $_POST['Name'];
        $email   = $_POST['email'];
        $phone   = $_POST['phone'];
        $address = $_POST['address'];
        $place   = $_POST['place'];
        $number  = $_POST['number'];
        $date    = $_POST['date'];

        $request = "INSERT INTO book_table (RNo, User_Name, Email, Phone, Addr, Place_toVisit, NO_guster, tour_starts) 
                    VALUES (DEFAULT, '$name', '$email', '$phone', '$address', '$place', '$number', '$date')";

        $execute = mysqli_query($con, $request);

        if($execute) {
            // Success Alert for Booking
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                window.onload = function() {
                    Swal.fire({
                        title: 'Booking Confirmed!',
                        text: 'Welcome to Bishoftu! Your registration was successful.',
                        icon: 'success',
                        confirmButtonColor: '#2cb6a0',
                        confirmButtonText: 'Back to Home'
                    }).then((result) => {
                        window.location.href = 'Home.html';
                    });
                };
            </script>";
        } else {
            // Error Alert for Booking
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                window.onload = function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'Go Back'
                    }).then((result) => {
                        window.history.back();
                    });
                };
            </script>";
        }
    }

    // --- Part 2: Newsletter Notification ---
    if(isset($_POST['notify'])){
        $email_recive = $_POST['email'];

        $requests = "INSERT INTO mail_table (RNO, email) VALUES (DEFAULT, '$email_recive')";
        $works = mysqli_query($con, $requests);

        if($works) {
            // Success Alert for Newsletter
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                window.onload = function() {
                    Swal.fire({
                        title: 'Subscribed!',
                        text: 'We will keep you updated on Bishoftu news.',
                        icon: 'success',
                        confirmButtonColor: '#2cb6a0'
                    }).then((result) => {
                        window.location.href = 'Home.html';
                    });
                };
            </script>";
        } else {
            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                window.onload = function() {
                    Swal.fire({
                        title: 'Error',
                        text: 'Subscription failed.',
                        icon: 'error'
                    }).then((result) => {
                        window.location.href = 'Home.html';
                    });
                };
            </script>";
        }
    }
?>
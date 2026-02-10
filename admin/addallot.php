<?php
include '../db.php';
session_start();
if(isset($_POST['addallotment'])){
    $room = $_POST['room'];
    $room = mysqli_real_escape_string($conn, $room);
    $room = htmlentities($room);
    $class = $_POST['class'];
    $class = mysqli_real_escape_string($conn, $class);
    $class = htmlentities($class);
    $start = $_POST['start'];
    $start = mysqli_real_escape_string($conn, $start);
    $start = htmlentities($start);
    $end = $_POST['end'];
    $end = mysqli_real_escape_string($conn, $end);
    $end = htmlentities($end);
    $exam_name = $_POST['exam_name'];
    $exam_name = mysqli_real_escape_string($conn,$exam_name);
    $exam_name = htmlentities($exam_name);
    $date = $_POST['date'];
    $date = mysqli_real_escape_string($conn,$date);
    $date = htmlentities($date);
    $stime = $_POST['stime'];
    $stime = mysqli_real_escape_string($conn,$stime);
    $stime = htmlentities($stime);
    $etime = $_POST['etime'];
    $etime = mysqli_real_escape_string($conn ,$etime);
    $etime = htmlentities($etime);

    $insert = "insert into batch(class_id, room_id, startno, endno) VALUES ('$class','$room','$start','$end')";
    $insert2 ="insert into table_name(exam_name,date,stime,etime)VALUES('$exam_name','$date','$stime','$etime')"; 
    $insert_query = mysqli_query($conn, $insert) && mysqli_query($conn,$insert2);
    if($insert_query){
        $_SESSION['batch'] = "New allotment placed successfully.";
    }
    else{
        $_SESSION['batchnot'] = "Error!! New allotment not placed.";
    }
    header("Location: dashboard.php");
}

?>
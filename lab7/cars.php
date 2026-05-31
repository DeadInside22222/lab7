<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    require_once"setting.php";
    $dbconn = @mysqli_connect($host,$user,$pwd,$sql_db);
    if($dbconn){
        $query="SELECT*From cars";
        $result=@mysqli_query($dbconn,$query);
        if($result)
            {
                while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['car_id'] . "</td>";
    echo "<td>" . $row['make'] . "</td>";
    echo "<td>" . $row['model'] . "</td>";
    echo "<td>" . $row['price'] . "</td>";
    echo "<td>" . $row['yom'] . "</td>";
    echo "</tr>";
}

            }
        else{
           echo" <p>There are no cars to display</p>";
        }
        mysqli_close($dbconn);

    }
    else
        echo "<p>Unable to connect to the db</p>";
    ?>
    
</body>
</html>
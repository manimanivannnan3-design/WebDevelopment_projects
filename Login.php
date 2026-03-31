<html>
  <head>
    <title>log.in page</title>
    <link type="text/css" href="shadow.css" rel="stylesheet">
  </head>
  <body>
    <form method="post" action="">
    <fieldset>
      <legend>Log.in page</legend>
      <label for="name">Full name:</label>
      <input type="text" name="name" id="name"> <br> <br>
      <label for="email">Email address:</label> <br>
      <input type="email" name="email" id="email"> <br> <br>
      <label for="phone">phone number:</label>
      <input type="number" name="phone" id="phone"> <br> <br>
      <label for="age">Age</label>
      <input type="number" name="age" id="age"> <br> <br>
      Gender: <br>
      <label for="male">Male</label>
      <input type="radio" name="gender" value="male" id="male">
      <label for="female">Female</label>
      <input type="radio" name="gender" value="female" id="female"> <br>
      <input type="submit" name="submit" value="submit">
      <input type="reset" name="cancel" value="cancel">
    </fieldset>
    </form>
    <?php
    if(isset($_POST['submit'])){
    $host="localhost";
    $user="root";
    $password="";
    $database="al25";
    $conn=new mysqli($host,$user,$password,$database);
    if($conn->connect_error){
    die('connection error!'.$conn->connect_error);
    }
    $stmt=$conn->prepare("INSERT INTO USER (name,email,phone,age,gender) Values(?,?,?,?,?);");
    $stmt->bind_param("sssis",$_POST['name'],$_POST['email'],$_POST['phone'],$_POST['age'],$_POST['gender']);
    if($stmt->execute()){
       echo "Record saved Sucessfully";
    }
    else{
       echo "Error!".$stmt->error;
    }
    $stmt->close();
    $conn->close();
    }
    ?>
  </body>
</html>

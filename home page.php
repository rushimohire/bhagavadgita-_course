<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bhagavad Gita Course</title>
    <link rel="#STYLES.CSS" href="#STYLES.CSS">
</head>
<style>
    *{
    margin: 0px;
    padding: 0px;
}
.bgimage{
    background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),url("../Assets/01\ home.jpg");
    background-size: 100%;
    width: 100%;
    height: 100vh;
}
.menu{
    width: 100%;
    height: 100px;
    background-color: rgba(0, 0, 0, 0.1);
}
.leftmenu{
    width: 20%;
    line-height: 100Px;
    float: left;
}
.leftmenu h4{
    padding-left: 70px;
    font-weight: bold;
    color: white;
    font-size: 22px;
    font-family: 'montserrat', sans-serif;
}
.rightmenu{
    width: 60%;
    height: 100Px;
    float: right;
}
.rightmenu ul{
    margin-left: 300px;
}
.rightmenu ul li{
    display: inline-block;
    font-family: 'montserrat', sans-serif ;
    list-style: none;
    font-size: 15px;
    color: rgb(11, 5, 5);
    font-weight: bold;
    line-height: 100px;
    margin-left: 200px;
    text-transform: uppercase;
    cursor: pointer;
}
.rightmenu ul li:hover{
    color: #e6e8e8;
}
#firstlist{
   color: #22b7d4; 
}
.text{
    width: 100%;
    margin-top:185px ;
    text-transform: uppercase;
    text-align: center;
    color: white;

}
.btn:hover{
    background-color: rgb(201, 198, 198);
    color: rgb(216, 54, 54);
}
.text h4{
    font-size: 14px;
    font-family: 'open sans', sans-serif;
}
.text h1{
    font-size: 62px;
    font-family: 'montserrat', sans-serif ;
    font-weight: 700px;
    margin: 14px 0px;
}
.text h3{
    font-size: 15px;
    font-family: 'open sans', sans-serif;
}
.btn{
    background-color: rgba(255,255,255, 0.164);
    color: rgb(236, 230, 230);
    font-family: 'montserrat', sans-serif ;
    border: none;
    font-size: 15px;
    font-weight: bold;
    text-transform: uppercase;
    line-height: 40px;
    width: 150px;
    margin-top: 25px;
    border: 3px solid rgb(238, 237, 237);
    cursor: pointer;
}
.btn:hover{
    background-color: rgb(201, 198, 198);
    color: black;
}
</style>
<body>
    <div class="bgimage">
        <div class="menu">

            <div class="leftmenu">
                <h4> HARI KRISHAN </h4>
            </div>

            <div class="rightmenu">
                <ul>




                    
                    <li><a href="about us.php">ABOUT US</a></li>
                    
                    <li><a href="contact.php">CONTACT US</a></li>
                </ul>
            </div>

        </div>
        <div class="text">
            <h4>धर्मो रक्षति रक्षितः</h4>
            <h1> Bhagavad Gita Course </h1>
            <h3> The Power of GOD is with you all the time. </h3>
            <button class="btn"><a href="login1.php"> Login</a></button>
            <button class="btn"><a href="signup.php">Registration</a> </button>
        </div>

    </div>
    <!-- /* coding with nick */ -->
</body>
</html>


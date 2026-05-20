<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
<head>

<style>
    *{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body{
    background-color:#e6acf3;
    background-repeat: no-repeat;
    background-size: cover;
    min-height: 100vh;
}

.header{
    width: 100%;
  	height: 50px;
      background: linear-gradient(to bottom right, #e992dc 0%, #c95cea 100%);
                  padding: 0 8%;
    position: relative;
    color: #fff;
}

nav{
    display: flex;
    align-items: center;
    padding-bottom: 80px;
   

}
.title{
    width: 700px;
    font-size: 30px;
    font-weight: bold;
    color:black;
    
}
.logo img{
     width:50px;
     height: 50px;
     margin-right: 25px;

}
nav ul{
    font-size: 18px;
    font-weight: bold;
    width: 100%;
    text-align: right;
    list-style:none;
    margin-right: 50px;
    margin-top: -23px;

}
nav ul li{
    display: inline-block;
    margin: 5px 15px;

}
nav ul li a{
   text-decoration: none;
   color: var(--text-color);
   font-weight: 500;
	color:black;
     font-weight: bold;

}
</style>
</head>
<body>
  <div class="header">
        <nav id="Box">
            
            <p class="title">Admin</p>
            <ul style="margin-top: 5px;">
              
                <li><a href="adminadd.php">Add</a></li>
                <li><a href="adminview.php">View</a></li>
                <li><a href="adminLogOut.php">Logout</a></li>
                
            </ul>
        </nav>
</div>
</body>
</html>

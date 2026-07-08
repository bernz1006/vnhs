<?php 
include 'admin/db_connect.php'; 
?>
<style>
#portfolio .img-fluid{
    width: calc(100%);
    height: 30vh;
    z-index: -1;
    position: relative;
    padding: 1em;
}
.event-list{
cursor: pointer;
}
span.hightlight{
    background: yellow;
}
.banner{
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 26vh;
        width: calc(30%);
    }
    .banner img{
        width: calc(100%);
        height: calc(100%);
        cursor :pointer;
    }
.event-list{
cursor: pointer;
border: unset;
flex-direction: inherit;
}

.event-list .banner {
    width: calc(40%)
}
.event-list .card-body {
    width: calc(60%)
}
.event-list .banner img {
    border-top-left-radius: 5px;
    border-bottom-left-radius: 5px;
    min-height: 50vh;
}
span.hightlight{
    background: yellow;
}
.banner{
   min-height: calc(100%)
}
 @keyframes rainbow {
      0% { color: violet; }
      16.666% { color: indigo; }
      33.333% { color: blue; }
      50% { color: green; }
      66.666% { color: yellow; }
      83.333% { color: orange; }
      100% { color: red; }
    }
#rainbow {
  font-size: 2rem;
   font-size: 40px;
      font-weight: bold;
  color: white;

     
}
header.masthead {
  padding-top: 10rem;
  padding-bottom: calc(10rem - 4.5rem);
}
header.masthead:before {
    content: "";
    background: #00000087;
    position: absolute;
    width: calc(100%);
    /* height: calc(100%); */
    top: 0;
    height: 79vh;
    z-index: 1;
}
header.masthead>div{
position: relative;
z-index: 2;
}
</style>
        <header class="masthead" style="height:30em;">
            <div class="container-fluid h-100" >
                <div class="row h-90 align-items-center justify-content-center text-center">
                    <div class="col-lg-8 align-self-end mb-4 page-title">
                    	<h2 class="text-white">Welcome to </h2>
						<center><div>
                          <p id="rainbow"><?php echo $_SESSION['system']['name']; ?></p>
						  </div></center>
                        

                    <div class="col-md-12 mb-2 justify-content-center">
                    </div>                        
                    </div>
                    
                </div>
            </div>
        </header>
    
<!DOCTYPE html>
<html lang="en">
<?php
session_start();
include('admin/db_connect.php');
if (!isset($_SESSION['login_id'])) {
    header("Location: index.php");
    exit();
}

ob_start();
$query = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
foreach ($query as $key => $value) {
    if (!is_numeric($key))
        $_SESSION['system'][$key] = $value;
}
ob_end_flush();
include('header.php');
?>
<style>
    header.masthead {
        background: url(./admin/assets/uploads/<?php echo $_SESSION['system']['cover_img'] ?>);
        background-repeat: no-repeat;
        background-size: cover;
    }

    #viewer_modal .btn-close {
        position: absolute;
        z-index: 999999;
        /*right: -4.5em;*/
        background: unset;
        color: white;
        border: unset;
        font-size: 27px;
        top: 0;
    }

    #viewer_modal .modal-dialog {
        width: 80%;
        max-width: unset;
        height: calc(90%);
        max-height: unset;
    }

    #viewer_modal .modal-content {
        background: black;
        border: unset;
        height: calc(100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #viewer_modal img,
    #viewer_modal video {
        max-height: calc(100%);
        max-width: calc(100%);
    }

    body,
    footer {
        background: #000000e6 !important;
    }

    .icon {
        cursor: pointer;
        height: 3rem;
    }

    /* Style for the dropdown container */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    /* Style for the dropdown button */
    .dropdown-button {
      cursor: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="blue" width="24" height="24"><path d="M0 0h24v24H0z" fill="none"/><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/></svg>'), auto;
            background-color: #ddd;
            color: black;
            padding: 10px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 20px; /* Rounded border */
            cursor: pointer;
            display: flex;
            align-items: center; /* Center icon vertically */
            justify-content: center; /* Center icon horizontally */
        }

        .dropdown-button i {
            margin-right: 5px; /* Add space between icon and text */
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-item {
            padding: 10px 15px;
            display: block;
            cursor: pointer;
        }

    /* Style for the active dropdown item */
    .dropdown-item.active {
    background-color: #4CAF50;
    color: blue;
    cursor: pointer; /* Ensure cursor is pointer for active items */
    }
    .dropdown-button[data-status='On'] {
    background-color: green;
    color: white;
}

/* Style for the dropdown button when notifications are off */
.dropdown-button[data-status='Off'] {
    background-color: red;
    color: white;
}
.icon {
  cursor: pointer;
  height: 3rem;
}
</style>

<body id="page-top">
    <!-- Navigation-->
    <div class="toast" id="alert_toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-body text-white">
        </div>
    </div>
    
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" id="mainNav" style="background-color: #987554;">
    <div class="dropdown">
    <button class="dropdown-button"><i class="fa fa-bell"></i></button>
    <div class="dropdown-content">
        <div class="dropdown-item" data-status="On">Turn On Notifications</div>
        <div class="dropdown-item" data-status="Off">Turn Off Notifications</div>
    </div>
</div>

         <div class="col-md-6 float-left container">
            <a class="navbar-brand js-scroll-trigger" href="./">
			<img
            src="./admin/images/logo.png"
            alt="bnh logo"
            class="icon"
          />
			<strong style="color:lightgreen;">VEGA NATIONAL HIGH SCHOOL<strong></a>
      
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto my-2 my-lg-0">
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="dashboard.php?page=home">Home</a></li>
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="dashboard.php?page=venue">Events</a></li>
					<!-- <li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=venue">Exams</a></li>
					<li class="nav-item"><a class="nav-link js-scroll-trigger" href="index.php?page=venue">Quizzes</a></li> -->
                    <li class="nav-item"><a class="nav-link js-scroll-trigger" href="dashboard.php?page=about">About</a></li>
                    <li class="nav-item">
                        <a href="#" class="nav-link js-scroll-trigger" id="logoutUser">Logout</a>
                    </li>

                </ul>

            </div>
   
        </div>
        <span>
        <?php echo isset($_SESSION['login_user']) ? $_SESSION['login_user'] : "Guest"; ?>
    </span>
    </nav>

    <?php
    $page = isset($_GET['page']) ? $_GET['page'] : "home";
    include $page . '.php';
    ?>

    <div class="modal fade" id="confirm_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmation</h5>
                </div>
                <div class="modal-body">
                    <div id="delete_content"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id='confirm' onclick="">Continue</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="uni_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                </div>
                <div class="modal-body">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Save</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="uni_modal_right" role='dialog'>
        <div class="modal-dialog modal-full-height  modal-md" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span class="fa fa-arrow-righ t"></span>
                    </button>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewer_modal" role='dialog'>
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
                <img src="" alt="">
            </div>
        </div>
    </div>
    <?php include('footer.php') ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
$(document).ready(function() {
    $("#logoutUser").click(function (e) {
            e.preventDefault(); // Prevent default link action

            Swal.fire({
                title: "Are you sure?",
                text: "You will be logged out!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, logout!"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Perform logout if confirmed
                    $.ajax({
                        url: "logout.php",
                        type: "POST",
                        success: function (response) {
                            Swal.fire({
                                title: "Logged out!",
                                text: "You have been logged out successfully.",
                                icon: "success",
                                timer: 1500,
                                showConfirmButton: false
                            });

                            setTimeout(() => {
                                window.location.href = "index.php"; // Redirect to login page
                            }, 1500);
                        }
                    });
                }
            });
        });
    $('.dropdown-button').click(function() {
        $('.dropdown-content').toggle();
    });

    $('.dropdown-item').click(function() {
        var status = $(this).attr('data-status');
        toggleNotifications(status);
        $('.dropdown-button').attr('data-status', status); // Set data-status attribute
        $('.dropdown-content').hide();

        if (status === 'On') {
            window.location.href = 'index.html'; // Redirect to index.html
        } else if (status === 'Off') {
            window.location.href = 'index.php'; // Redirect back to index.php
        }
    });

    function toggleNotifications(status) {
        if (status === 'On') {
            alert('Notifications turning on');
        } else if (status === 'Off') {
            alert('Notifications turned off');
        }
    }
});
</script>

</body>

<?php $conn->close() ?>

</html>

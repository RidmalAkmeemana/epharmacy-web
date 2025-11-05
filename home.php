<!DOCTYPE html>
<html lang="en">
<?php 
    require 'validator.php';
    require_once 'conn.php'
?>

<!-- index.html  21 Nov 2019 03:44:50 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Medical App - Admin Dashboard</title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="assets/css/app.min.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="assets/css/custom.css">
  <link rel='shortcut icon' type='image/x-icon' href='logo.png' />
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar sticky">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg
									collapse-btn"> <i data-feather="align-justify"></i></a></li>
            <li><a href="#" class="nav-link nav-link-lg fullscreen-btn">
                <i data-feather="maximize"></i>
              </a></li>
            <li>
              <form class="form-inline mr-auto">
                <div class="search-element">
                  <input class="form-control" type="search" placeholder="Search" aria-label="Search" data-width="200">
                  <button class="btn" type="submit">
                    <i class="fas fa-search"></i>
                  </button>
                </div>
              </form>
            </li>
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
          
          <li class="dropdown"><a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="assets/img/user.png"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
              <?php 
                $query = mysqli_query($conn, "SELECT * FROM `admin` WHERE `user_id` = '$_SESSION[user]'") or die(mysqli_error());
                $fetch = mysqli_fetch_array($query);
            ?>
              <div class="dropdown-title">
                        <?php 
                            echo $fetch['name'];
                        ?></div>
              <div class="dropdown-divider"></div>
              <a href="logout.php" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
            </div>
          </li>
        </ul>
      </nav>
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="home.php"> <img alt="image" src="logo.png" class="header-logo" /> <span
                class="logo-name">Medical App</span>
            </a>
          </div>
          <ul class="sidebar-menu">
            <li class="dropdown active">
              <a href="home.php" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
            <li class="dropdown">
              <a href="#" class="menu-toggle nav-link has-dropdown"><i
                  data-feather="briefcase"></i><span>Orders</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="p_orders.php">Prescription Orders</a></li>
                <li><a class="nav-link" href="n_orders.php">Non - Prescription Orders</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="cat.php" class="nav-link"><i data-feather="command"></i><span>Categories</span></a>
            </li>
            <li class="dropdown">
              <a href="add_admin.php" class="nav-link"><i data-feather="command"></i><span>Add Admin</span></a>
            </li>
            <li class="dropdown">
              <a href="products.php" class="nav-link"><i data-feather="shopping-bag"></i><span>Products</span></a>
            </li>
            <li class="dropdown">
              <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="grid"></i><span>Lab Tests</span></a>
              <ul class="dropdown-menu">
                <li><a class="nav-link" href="lab.php">List of Lab Tests</a></li>
                <li><a class="nav-link" href="req_test.php">Requested Lab Test</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="diet.php" class="nav-link"><i
                  data-feather="pie-chart"></i><span>Diet Plans</span></a>
            </li>
          </ul>
        </aside>
      </div>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="row ">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Products</h5>
                           <?php 
                              $con=mysqli_connect("localhost","root","","epharmacy");
                              // Check connection
                              if (mysqli_connect_errno())
                              {
                                echo "Failed to connect to MySQL: " . mysqli_connect_error();
                              } 

                                $sql="SELECT * FROM product";
                                $sql1="SELECT * FROM customer";
                                $sql2="SELECT * FROM category";
                                $sql3="SELECT * FROM product_order WHERE orderStatus = 'Approved'";

                                if ($result=mysqli_query($con,$sql))
                                {

                                  $rowcount=mysqli_num_rows($result);
                                  mysqli_free_result($result);
                                  $products = $rowcount;
                                }
                                if ($result1=mysqli_query($con,$sql1))
                                {

                                  $rowcount1=mysqli_num_rows($result1);
                                  mysqli_free_result($result1);
                                  $customers = $rowcount1;
                                }
                                if ($result2=mysqli_query($con,$sql2))
                                {

                                  $rowcount2=mysqli_num_rows($result2);
                                  mysqli_free_result($result2);
                                  $categories = $rowcount2;
                                }
                                if ($result3=mysqli_query($con,$sql3))
                                {

                                  $rowcount3=mysqli_num_rows($result3);
                                  mysqli_free_result($result3);
                                  $revanue = $rowcount3;
                                }
                                mysqli_close($con);
                          ?>
                          <h2 class="mb-3 font-18"><?php echo $products; ?></h2>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/1.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15"> Customers</h5>
                          <h2 class="mb-3 font-18"><?php echo $customers; ?></h2>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/2.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Categories</h5>
                          <h2 class="mb-3 font-18"><?php echo $categories; ?></h2>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/3.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">No of Sales</h5>
                          <h2 class="mb-3 font-18"><?php echo $revanue; ?></h2>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="assets/img/banner/4.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h4>List of Customers</h4>
                  <div class="card-header-form">
                    <form method="POST" action="home.php">
                      <div class="input-group">
                        <input type="text" name="parm" class="form-control" placeholder="Search">
                        <div class="input-group-btn">
                          <button class="btn btn-primary" name="search"><i class="fas fa-search"></i></button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <tr>
                        <th>Name of Customer</th>
                        <th>Address</th>
                        <th>Contact No</th>
                        <th>Email Address</th>
                        <th>Action</th>
                        
                      </tr>
                      <tr>
                      	<?php 

                            if(ISSET($_POST['search']))
                            {
                                $prm = $_POST['parm'];

                                require_once("config2.php"); 
                                $z = $conn->query("SELECT * FROM customer WHERE email = '$prm' OR fname = '$prm' OR phoneNo = '$prm' ORDER BY fname ASC") or die ($conn->error());
                                while($row = $z->fetch_array())
                                {
                            
                      ?>
                        <td class="text-truncate">
                          <ul class="list-unstyled order-list m-b-0 m-b-0">
                            <li class="team-member team-member-sm"><img class="user-img-radious-style"
                                src="<?php echo $row['image']; ?>" alt="user" data-toggle="tooltip" title=""
                                data-original-title="<?php echo $row['fname']; ?>"></li>
                            <li class="avatar avatar-sm"><span class="badge badge-primary">&nbsp;<?php echo $row['fname']; ?>&nbsp;<?php echo $row['lname']; ?></span></li>
                          </ul>
                        </td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['phoneNo']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><a href="profile.php?username=<?php echo $row['email']; ?>" class="btn btn-outline-primary">Detail</a></td>
                      </tr>
                      <?php     }
                            }
                            else
                            {
                                require_once("config2.php"); 
                                $z = $conn->query("SELECT * FROM customer ORDER BY fname ASC") or die ($conn->error());
                                while($row = $z->fetch_array())
                                {
                            
                      ?>
                        <td class="text-truncate">
                          <ul class="list-unstyled order-list m-b-0 m-b-0">
                            <li class="team-member team-member-sm"><img class="user-img-radious-style"
                                src="<?php echo $row['image']; ?>" alt="user" data-toggle="tooltip" title=""
                                data-original-title="<?php echo $row['fname']; ?>"></li>
                            <li class="avatar avatar-sm"><span class="badge badge-primary">&nbsp;<?php echo $row['fname']; ?>&nbsp;<?php echo $row['lname']; ?></span></li>
                          </ul>
                        </td>
                        <td><?php echo $row['address']; ?></td>
                        <td><?php echo $row['phoneNo']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><a href="profile.php?username=<?php echo $row['email']; ?>" class="btn btn-outline-primary">Detail</a></td>
                      </tr>
                      <?php     }
                          }
                       ?>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <div class="settingSidebar">
          <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
          </a>
          <div class="settingSidebar-body ps-container ps-theme-default">
            <div class=" fade show active">
              <div class="setting-panel-header">Setting Panel
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Select Layout</h6>
                <div class="selectgroup layout-color w-50">
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout" checked>
                    <span class="selectgroup-button">Light</span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
                    <span class="selectgroup-button">Dark</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Sidebar Color</h6>
                <div class="selectgroup selectgroup-pills sidebar-color">
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar" checked>
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Color Theme</h6>
                <div class="theme-setting-options">
                  <ul class="choose-theme list-unstyled mb-0">
                    <li title="white" class="active">
                      <div class="white"></div>
                    </li>
                    <li title="cyan">
                      <div class="cyan"></div>
                    </li>
                    <li title="black">
                      <div class="black"></div>
                    </li>
                    <li title="purple">
                      <div class="purple"></div>
                    </li>
                    <li title="orange">
                      <div class="orange"></div>
                    </li>
                    <li title="green">
                      <div class="green"></div>
                    </li>
                    <li title="red">
                      <div class="red"></div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="mini_sidebar_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Mini Sidebar</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="sticky_header_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Sticky Header</span>
                  </label>
                </div>
              </div>
              <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
                <a href="#" class="btn btn-icon icon-left btn-primary btn-restore-theme">
                  <i class="fas fa-undo"></i> Restore Default
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <footer class="main-footer">
        <div class="footer-left">
          <a href="#">Medical App</a></a>
        </div>
        <div class="footer-right">
        </div>
      </footer>
    </div>
  </div>
  <!-- General JS Scripts -->
  <script src="assets/js/app.min.js"></script>
  <!-- JS Libraies -->
  <script src="assets/bundles/apexcharts/apexcharts.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="assets/js/page/index.js"></script>
  <!-- Template JS File -->
  <script src="assets/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="assets/js/custom.js"></script>
</body>


<!-- index.html  21 Nov 2019 03:47:04 GMT -->
</html>
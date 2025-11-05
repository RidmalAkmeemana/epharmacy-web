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
            <li class="dropdown">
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
            <li class="dropdown active">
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
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-6 col-lg-6">
                <div class="card">
                  <div class="card-header">
                    <h4>Update Product</h4>
                  </div>
                  <?php
                    $id = $_REQUEST["id"];
                    $name = $_REQUEST["name"];
                    $description = $_REQUEST["des"];
                    $price = $_REQUEST["price"];
                  ?>
                  <form method="POST" action="upd_product.php" enctype="multipart/form-data">
                    <div class="card-body">
                      <div class="form-group">
                      <label>Product ID</label>
                      <input required="True" readonly="True" type="text" name="pro_id" value="<?php echo $id; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                      <label>Name of Product</label>
                      <input required="True" type="text" name="pro_name" value="<?php echo $name; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                      <label>Description</label>
                      <textarea required="True" name="pro_description" value="<?php echo $description; ?>" class="form-control"><?php echo $description; ?></textarea>
                    </div>

                    <?php
class DBController {
  private $host = "localhost";
  private $user = "root";
  private $password = "";
  private $database = "epharmacy";
  private $conn;
  
        function __construct() {
        $this->conn = $this->connectDB();
  } 
  function connectDB() {
    $conn = mysqli_connect($this->host,$this->user,$this->password,$this->database);
    return $conn;
  }
        function runQuery($query) {
                $result = mysqli_query($this->conn,$query);
                while($row=mysqli_fetch_assoc($result)) {
                $resultset[] = $row;
                }   
                if(!empty($resultset))
                return $resultset;
  }
}
$db_handle = new DBController();
$countryResult = $db_handle->runQuery("SELECT * FROM category ORDER BY catName ASC");
?>
        <div class="form-group">
        <label>Select Category</label>
          <select class="form-control" name="pro_category" required="True">
                        <?php
                        if (! empty($countryResult)) {
                            foreach ($countryResult as $key => $value) {
                                echo '<option value="' . $countryResult[$key]['catID'] . '">' . $countryResult[$key]['catName'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                    <div class="form-group">
                      <label>Price (LKR)</label>
                      <input required="True" type="text" name="pro_price" value="<?php echo $price; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                      <label>File</label>
                      <input required="True" type="file" name="pro_image" class="form-control">
                    </div>
                  <div class="card-footer text-right">
                    <button class="btn btn-primary mr-1" name="save" type="submit">Update</button>
                    <button class="btn btn-secondary" type="reset">Reset</button>
                  </div>
                </div>
                  </form> 
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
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
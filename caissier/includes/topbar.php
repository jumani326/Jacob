
    <div class="header py-4">
      <div class="container-fluid">
        <div class="d-flex">
          <a class="header-brand" href="./index.php">
            <img src="./demo/brand/logo.png" class="header-brand-img" alt="POS logo"> Librairie Al Houda
          </a>
          <div class="d-flex order-lg-2 ml-auto">
            <div class="nav-item dropdown">
              <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-person-circle me-2" viewBox="0 0 16 16">
                  <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                  <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                </svg>
                <span class="text-dark"><?php echo htmlspecialchars($_SESSION['cas_name']); ?></span>
              </a>
              <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="logout.php">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right me-2" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                  </svg>
                  Déconnexion
                </a>
              </div>
                <span class="avatar" style="background-image: url(./demo/administrator.png)"></span>
                <span class="ml-2 d-none d-lg-block">
                  <span class="text-default">caissier</span>
                  <small class="text-muted d-block mt-1"></small>
                </span>
              </a>
              <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                <a class="dropdown-item" href="#">
                  <i class="dropdown-icon fe fe-log-out"></i> Sign out
                </a>
              </div>
            </div>
          </div>
          <a href="#" class="header-toggler d-lg-none ml-3 ml-lg-0" data-toggle="collapse" data-target="#headerMenuCollapse">
            <span class="header-toggler-icon"></span>
          </a>
        </div>
      </div>
    </div>
    <div class="header collapse d-lg-flex p-0" id="headerMenuCollapse">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-lg-3 ml-auto">
            <form class="input-icon my-3 my-lg-0">
              <input type="search" class="form-control header-search" placeholder="Search&hellip;" tabindex="1">
              <div class="input-icon-addon">
                <i class="fe fe-search"></i>
              </div>
            </form>
          </div>
          <div class="col-lg order-lg-first">
            <ul class="nav nav-tabs border-0 flex-column flex-lg-row">
              <li class="nav-item">
                <a href="./index.php" class="nav-link text-dark"><img src="./demo/menu/calculator.png" class="menu-icon"> <strong>Sales</strong></a>
              </li>
              <li class="nav-item">
                <a href="javascript:void(0)" class="nav-link text-dark" data-toggle="dropdown"><img src="./demo/menu/box.png" class="menu-icon"> <strong>Stock Master</strong></a>
                <div class="dropdown-menu dropdown-menu-arrow">
                  <a href="./Categories.php" class="dropdown-item ">Categories</a>
                  <a href="./products.php" class="dropdown-item ">Products</a>
                </div>
              </li>
              <li class="nav-item dropdown">
                <a href="javascript:void(0)" class="nav-link text-dark" data-toggle="dropdown"><img src="./demo/menu/barcode.png" class="menu-icon"> <strong>Inventory</strong></a>
                <div class="dropdown-menu dropdown-menu-arrow">
                  <a href="./maps.php" class="dropdown-item ">Stock-In</a>
                  <a href="./icons.php" class="dropdown-item ">Stock-out</a>
                </div>
              </li>
              <li class="nav-item">
                <a href="./index.php" class="nav-link text-dark"><img src="./demo/menu/note.png" class="menu-icon"> <strong>Reports</strong></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

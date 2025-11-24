<?php
session_start();
include_once("header.php");
include_once("../dboperation.php");
$obj = new dboperation();

?>
        <div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Dashboard</h3>
                <h6 class="op-7 mb-2">SwapShelf Admin Dashboard</h6>
              </div>
              <div class="ms-md-auto py-2 py-md-0">
                <a href="#" class="btn btn-label-info btn-round me-2">Manage</a>
                <a href="../User/bookadd.php" class="btn btn-primary btn-round">Add Customer</a>
              </div>
            </div>
           <div class="row">
  <!-- Total Users -->
  <div class="col-sm-6 col-md-3">
    <div class="card card-stats card-round">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
            <div class="icon-big text-center icon-primary bubble-shadow-small">
              <i class="fas fa-users"></i>
            </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
            <div class="numbers">
              <p class="card-category">Registered Users</p>
              <h4 class="card-title">
                <?php
                  $sql = "SELECT COUNT(*) AS total_users FROM tbl_user";
                  $res = $obj->executequery($sql);
                  $row = mysqli_fetch_array($res);
                  echo $row['total_users'];
                ?>
              </h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Books -->
  <div class="col-sm-6 col-md-3">
    <div class="card card-stats card-round">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
            <div class="icon-big text-center icon-info bubble-shadow-small">
              <i class="fas fa-book"></i>
            </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
            <div class="numbers">
              <p class="card-category">Books Listed</p>
              <h4 class="card-title">
                <?php
                  $sql = "SELECT COUNT(*) AS total_books FROM tbl_booklist";
                  $res = $obj->executequery($sql);
                  $row = mysqli_fetch_array($res);
                  echo $row['total_books'];
                ?>
              </h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Exchanges -->
  <div class="col-sm-6 col-md-3">
    <div class="card card-stats card-round">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
            <div class="icon-big text-center icon-success bubble-shadow-small">
              <i class="fas fa-exchange-alt"></i>
            </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
            <div class="numbers">
              <p class="card-category">Total Exchanges</p>
              <h4 class="card-title">
                <?php
                  $sql = "SELECT COUNT(*) AS total_exchanges FROM tbl_exchange_request";
                  $res = $obj->executequery($sql);
                  $row = mysqli_fetch_array($res);
                  echo $row['total_exchanges'];
                ?>
              </h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Total Categories -->
  <div class="col-sm-6 col-md-3">
    <div class="card card-stats card-round">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
            <div class="icon-big text-center icon-secondary bubble-shadow-small">
              <i class="fas fa-layer-group"></i>
            </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
            <div class="numbers">
              <p class="card-category">Categories</p>
              <h4 class="card-title">
                <?php
                  $sql = "SELECT COUNT(*) AS total_cat FROM tbl_category";
                  $res = $obj->executequery($sql);
                  $row = mysqli_fetch_array($res);
                  echo $row['total_cat'];
                ?>
              </h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-8">
    <div class="card card-round">
      <div class="card-header">
        <div class="card-head-row">
          <div class="card-title">Book Exchange Statistics</div>
          <div class="card-tools">
            <a
              href="#"
              class="btn btn-label-success btn-round btn-sm me-2"
            >
              <span class="btn-label">
                <i class="fa fa-file-export"></i>
              </span>
              Export
            </a>
            <a href="#" class="btn btn-label-info btn-round btn-sm">
              <span class="btn-label">
                <i class="fa fa-print"></i>
              </span>
              Print
            </a>
          </div>
        </div>
      </div>

      <div class="card-body">
        <div class="chart-container" style="min-height: 375px">
          <canvas id="bookStatsChart"></canvas>
        </div>
        <div id="chartLegend"></div>
      </div>
    </div>
  </div>
</div>

<?php
// Fetch counts from your tables
$userCount = mysqli_fetch_array($obj->executequery("SELECT COUNT(*) AS total FROM tbl_user"))['total'];
$bookCount = mysqli_fetch_array($obj->executequery("SELECT COUNT(*) AS total FROM tbl_booklist"))['total'];
$exchangeCount = mysqli_fetch_array($obj->executequery("SELECT COUNT(*) AS total FROM tbl_exchange_request"))['total'];
$categoryCount = mysqli_fetch_array($obj->executequery("SELECT COUNT(*) AS total FROM tbl_category"))['total'];
?>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('bookStatsChart').getContext('2d');
  const bookStatsChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Users', 'Books', 'Exchanges', 'Categories'],
      datasets: [{
        label: 'Count',
        data: [<?php echo $userCount; ?>, <?php echo $bookCount; ?>, <?php echo $exchangeCount; ?>, <?php echo $categoryCount; ?>],
        backgroundColor: [
          'rgba(54, 162, 235, 0.7)',
          'rgba(255, 159, 64, 0.7)',
          'rgba(75, 192, 192, 0.7)',
          'rgba(153, 102, 255, 0.7)'
        ],
        borderColor: [
          'rgba(54, 162, 235, 1)',
          'rgba(255, 159, 64, 1)',
          'rgba(75, 192, 192, 1)',
          'rgba(153, 102, 255, 1)'
        ],
        borderWidth: 1,
        borderRadius: 8
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#111',
          titleFont: { size: 14 },
          bodyFont: { size: 13 }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 }
        }
      }
    }
  });
</script>
           <div class="row">
  <div class="col-md-4">
    <div class="card card-round">
      <div class="card-body">
        <div class="card-head-row card-tools-still-right">
          <div class="card-title">New Users</div>
          <div class="card-tools">
            <div class="dropdown">
              <button
                class="btn btn-icon btn-clean me-0"
                type="button"
                id="dropdownMenuButton"
                data-bs-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                <i class="fas fa-ellipsis-h"></i>
              </button>
              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" href="#">View All</a>
                <a class="dropdown-item" href="#">Send Message</a>
              </div>
            </div>
          </div>
        </div>

        <div class="card-list py-4">
          <?php
          // Fetch latest 6 users from database
          $res = $obj->executequery("SELECT user_id, username, profile_img FROM tbl_user ORDER BY regdate DESC LIMIT 6");
          while ($user = mysqli_fetch_array($res)) { ?>
            <div class="item-list">
              <div class="avatar">
                <?php if($user['profile_img']) { ?>
                  <img src="../UserUpload/<?php echo $user['profile_img']; ?>" alt="..." class="avatar-img rounded-circle" />
                <?php } else { 
                  // Show first letter if no image
                  $firstLetter = strtoupper(substr($user['username'], 0, 1)); ?>
                  <span class="avatar-title rounded-circle border border-white bg-primary"><?php echo $firstLetter; ?></span>
                <?php } ?>
              </div>
              <div class="info-user ms-3">
                <div class="username"><?php echo $user['username']; ?></div>
                
              </div>
              <button class="btn btn-icon btn-link op-8 me-1" title="Send Message">
                <i class="far fa-envelope"></i>
              </button>
              <button class="btn btn-icon btn-link btn-danger op-8" title="Block User">
                <i class="fas fa-ban"></i>
              </button>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
 <!-- </div>  -->
   <!-- <div class="row"> -->
  <div class="col-md-8">
    <div class="card card-round">
      <div class="card-header">
        <div class="card-head-row card-tools-still-right">
          <div class="card-title">Transaction History</div>
          <div class="card-tools">
            <div class="dropdown">
              <button
                class="btn btn-icon btn-clean me-0"
                type="button"
                id="dropdownMenuButton"
                data-bs-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                <i class="fas fa-ellipsis-h"></i>
              </button>
              <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <a class="dropdown-item" href="#">View All</a>
                <a class="dropdown-item" href="#">Export CSV</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table align-items-center mb-0">
            <thead class="thead-light">
              <tr>
                <th scope="col">Transaction ID</th>
                <th scope="col" class="text-end">Date & Time</th>
                <th scope="col" class="text-end">Amount</th>
                <th scope="col" class="text-end">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Fetch last 10 transactions (replace with your table & fields)
              //$userId = $_SESSION['user_id'];
              $res = $obj->executequery("SELECT * FROM tbl_payment  ORDER BY pay_date DESC LIMIT 10");
              while($trans = mysqli_fetch_array($res)) { ?>
                <tr>
                  <th scope="row">
                    <button class="btn btn-icon btn-round btn-success btn-sm me-2">
                      <i class="fa fa-check"></i>
                    </button>
                    Payment from #<?php echo $trans['payment_id']; ?>
                  </th>
                  <td class="text-end">
                    <?php echo date('M d, Y, h:ia', strtotime($trans['pay_date'])); ?>
                  </td>
                  <td class="text-end">
                    ₹<?php echo number_format($trans['p_totalamount'], 2); ?>
                  </td>
                  <td class="text-end">
                    <?php
                    $status = $trans['p_status']; // 'Completed', 'Pending', 'Failed'
                    $badge = 'badge-secondary';
                    if($status=='Completed') $badge='badge-success';
                    elseif($status=='Pending') $badge='badge-warning';
                    elseif($status=='Failed') $badge='badge-danger';
                    ?>
                    <span class="badge <?php echo $badge; ?>"><?php echo $status; ?></span>
                  </td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
       </div>
        </div>
              
<?php
include_once("footer.php");
?>
      
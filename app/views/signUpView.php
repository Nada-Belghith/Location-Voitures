<?php
include '/wamp64/www/LocationVoitures/inc/header.php'
?>

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v6.0.0/css/all.css" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" />
<link rel="stylesheet" href="/inc/css/mdb.min.css" />

<body>
  <header>
    <style>
      #intro {
        background: url(/assets/img/footer-bg.jpg) center no-repeat;
        height: 100vh;
      }
    </style>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('form1ExampleRole');
        const companyNameField = document.getElementById('companyNameField');

        roleSelect.addEventListener('change', function() {
          if (roleSelect.value === 'admin') {
            companyNameField.style.display = 'block';
          } else {
            companyNameField.style.display = 'none';
          }
        });
      });
    </script>
    </head>

    <main>
      <div id="intro" class="bg-image shadow-2-strong">
        <div class="mask d-flex align-items-center h-100" style="background-color: rgba(0, 0, 0, 0.4);">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-xl-5 col-md-8">
                <?php
                if (isset($_SESSION['error'])) {
                  echo '<div class="alert alert-danger text-center" role="alert">';
                  echo htmlspecialchars($_SESSION['error']);
                  echo '</div>';
                  unset($_SESSION['error']);
                }
                ?>
                <form action="index.php?action=signup" method="post" class="bg-white rounded shadow-5-strong p-5">
                  <h1 class="text-center">Sign Up</h1>
                  <div class="form-outline mb-4" data-mdb-input-init>
                    <input type="text" id="form1ExampleName" name="name" class="form-control" placeholder="Your Name" required="required">
                    <label class="form-label" for="form1ExampleName">Name</label>
                  </div>
                  <div class="form-outline mb-4" data-mdb-input-init>
                    <input type="email" id="form1Example1" name="username" class="form-control" placeholder="username" required="required" value="<?php echo (isset($_COOKIE['username'])) ? $_COOKIE['username'] : ''; ?>">
                    <label class="form-label" for="form1Example1">Email address</label>
                  </div>
                  <div class="form-outline mb-4" data-mdb-input-init>
                    <input type="password" id="form1Example2" name="password" class="form-control" placeholder="password" required="required" value="<?php echo (isset($_COOKIE['password'])) ? $_COOKIE['password'] : ''; ?>">
                    <label class="form-label" for="form1Example2">Password</label>
                  </div>
                  <div class="form-outline mb-4" data-mdb-input-init>
                    <label class="form-label" for="form1ExampleRole">Select Role</label>
                    <select id="form1ExampleRole" name="role" class="form-control" required="required">
                      <option value="client">User</option>
                      <option value="admin">Admin</option>
                    </select>
                  </div>
                  <div class="form-outline mb-4" id="companyNameField" style="display: none;" data-mdb-input-init>
                    <input type="text" id="companyName" name="companyname" class="form-control" placeholder="Enter company name" />
                    <label class="form-label" for="companyName">Company Name</label>
                  </div>
                  <div class="row mb-4">
                    <div class="col d-flex justify-content-center">
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary btn-block" data-mdb-ripple-init>Sign Up</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
  </header>

  <div>
    </main>
    <div>
      <?php
      include '/wamp64/www/LocationVoitures/inc/footer.php'
      ?>

      <script src="/inc/js/main.js"></script>
      <script type="text/javascript" src="/inc/js/mdb.umd.min.js"></script>
</body>

</html>
</div>
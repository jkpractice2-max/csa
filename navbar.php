<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSA Website</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">

    <a class="navbar-brand fw-bold" href="index.php">
      CSA Education
    </a>

    <button class="navbar-toggler" type="button"
    data-bs-toggle="collapse"
    data-bs-target="#navbarNav">

      <span class="navbar-toggler-icon"></span>

    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li>

        <li class="nav-item dropdown">

          <a class="nav-link dropdown-toggle"
          href="#"
          role="button"
          data-bs-toggle="dropdown">

          Module

          </a>

          <ul class="dropdown-menu">

            <li>
              <a class="dropdown-item"
              href="student/login.php">
              Student
              </a>
            </li>

            <li>
              <a class="dropdown-item"
              href="#">
              Videos
              </a>
            </li>

            <li>
              <a class="dropdown-item"
              href="#">
              Exam
              </a>
            </li>

          </ul>

        </li>

        <li class="nav-item dropdown">

          <a class="nav-link dropdown-toggle"
          href="#"
          role="button"
          data-bs-toggle="dropdown">

          Admin

          </a>

          <ul class="dropdown-menu">

            <li>
              <a class="dropdown-item"
              href="admin/admin-login.php">
              Admin Login
              </a>
            </li>

          </ul>

        </li>

      </ul>

    </div>

  </div>
</nav>
<!-- Student Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered">

    <div class="modal-content border-0 rounded-4 overflow-hidden">

      <div class="row g-0">

        <!-- Left Side -->
        <div class="col-md-5 d-none d-md-block">

          <div class="left-panel">

            <img src="images/logo.png"
                 width="180"
                 class="mb-4">

            <h2>Welcome Student</h2>

            <p>
              Login to access courses, exams,
              results and dashboard.
            </p>

            <img src="images/login.png"
                 class="img-fluid mt-4">

          </div>

        </div>

        <!-- Right Side -->
        <div class="col-md-7">

          <div class="right-panel">

            <div class="text-end">
              <button type="button"
                      class="btn-close"
                      data-bs-dismiss="modal">
              </button>
            </div>

            <h3 class="text-center mb-4">
              <i class="bi bi-person-circle"></i>
              Student Login
            </h3>

            <form action="student/login.php" method="POST">

              <div class="mb-3">
                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter Email"
                       required>
              </div>

              <div class="mb-3">

                <div class="input-group">

                  <input type="password"
                         name="password"
                         id="password"
                         class="form-control"
                         placeholder="Enter Password"
                         required>

                  <button type="button"
                          class="btn btn-dark"
                          onclick="togglePassword()">

                    <i class="bi bi-eye-fill"></i>

                  </button>

                </div>

              </div>

              <button type="submit"
                      name="login"
                      class="btn btn-login w-100">

                Login

              </button>

              <div class="text-center mt-3">
                <a href="student/forgot-password.php">
                  Forgot Password?
                </a>
              </div>

              <div class="text-center mt-3">
                Don't have account?
                <a href="student/register.php">
                  Register Here
                </a>
              </div>

            </form>

          </div>

        </div>

      </div>

    </div>

  </div>
</div>
</body>

<script>
function togglePassword() {
    let x = document.getElementById("password");

    if(x.type === "password"){
        x.type = "text";
    } else {
        x.type = "password";
    }
}
</script>

</html>
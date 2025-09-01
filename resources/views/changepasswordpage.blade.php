<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Swimming Pool Kurukshetra - Change Password</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  </head>
  <body>
    <div class="container-fluid">
      <div class="row login-box">
        <!-- Left Blue Shape -->
        <div class="col-md-6 p-0 d-none d-md-block">
          <div class="blue-shape w-100 h-100"></div>
        </div>

        <!-- Right Change Password Section -->
        <div class="col-md-6 d-flex justify-content-center align-items-center">
          <div class="login-card text-center">
            <img
              src={{asset ('images/loginlogo.png') }}
              alt="Swimming Icon"
              class="logo-img mb-3"
            />
            <h6 class="mb-4 loginheading">Swimming Pool Kurukshetra</h6>
            <form>
              <div class="mb-3 position-relative">
                <input
                  type="password"
                  class="form-control rounded-pill pe-5"
                  placeholder="Enter Old Password"
                  required
                />
                <span class="position-absolute end-0 top-50 translate-middle-y me-3">
                  <i class="bi bi-eye-slash"></i>
                </span>
              </div>

              <div class="mb-3 position-relative">
                <input
                  type="password"
                  class="form-control rounded-pill pe-5"
                  placeholder="Enter New Password"
                  required
                />
                <span class="position-absolute end-0 top-50 translate-middle-y me-3">
                  <i class="bi bi-eye-slash"></i>
                </span>
              </div>

              <div class="mb-4 position-relative">
                <input
                  type="password"
                  class="form-control rounded-pill pe-5"
                  placeholder="Confirm Password"
                  required
                />
                <span class="position-absolute end-0 top-50 translate-middle-y me-3">
                  <i class="bi bi-eye-slash"></i>
                </span>
              </div>

              <!-- Button Row -->
              <div class="d-flex justify-content-between gap-2">
                <button
                  type="button"
                  class="btn btn-secondary rounded-pill w-50"
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  class="btn btn-primary rounded-pill w-50"
                >
                  Change Password
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>

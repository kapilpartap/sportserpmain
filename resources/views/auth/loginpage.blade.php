<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



  <title>Swimming Pool Login</title>

  <link

    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"

    rel="stylesheet" />

  <link

    href="https://fonts.googleapis.com/css2?family=Roboto&display=swap"

    rel="stylesheet" />



  <link rel="stylesheet" href="{{ asset('css/style.css') }}">



</head>
<style>
  body {
    height: 100vh;
    overflow: hidden;
  }

  .blue-shape {
    display: flex;
    justify-content: end;
    align-items: start;
    padding: 350px;
  }

  .blue-shape .image_container img {
    width: 700px;
    height: 550px;
    transform: rotate(-45deg);
  }


  body {
    height: 100vh;
    overflow: hidden;
  }

  .blue-shape {
    display: flex;
    justify-content: end;
    align-items: start;
    padding: 350px;
  }

  .blue-shape .image_container img {
    width: 700px;
    height: 550px;
    transform: rotate(-45deg);
  }


  /* Layout and design */
  .blue-shape-container {
    display: flex;
    height: 100vh;
    overflow: hidden;
    position: relative;
    align-items: center;
    justify-content: flex-end;

  }

  .blue-shape {
    background-color: #1e96dc;
    /* clip-path: polygon(0 0, 40% 0, 100% 50%, 100% 50%, 40% 100%, 0 100%); */
    height: 5000px;
    width: 5000px;
    border-radius: 80px;
    transform: translateX(-1003px) rotate(45deg);
    position: absolute;
    clip-path: unset;

  }

  .login-card input {
    box-shadow: 0px 1px 2px 0px rgba(5, 32, 58, 0.10);
  }

  .login-card button{
    
    box-shadow: 0px 1px 2px 0px rgba(5, 32, 58, 0.10);
    border: 1px solid #dee2e6;
  }
</style>

<body>

  <div class="container-fluid">

    <div class="row login-box">

      <!-- Left Blue Shape -->

      <div class="col-md-7 p-0 d-none d-md-flex blue-shape-container pe-2">
        <!-- <div class="blue-shape ">
          <div class="image_container">
            <img src={{asset ('images/login_image.png') }} alt="">
          </div>
        </div> -->
        <img src="{{asset ('images/desktop-bg-shape.png') }}" alt="" class="w-100 h-100">
      </div>



      <!-- Right Login Section -->

      <!-- <div class="col-md-5 d-flex justify-content-center align-items-center">

        <div class="login-card text-center bg-danger">

          <img

            src={{asset ('images/loginlogo.png') }}

            alt="Swimming Icon"

            class="logo-img mb-2" />

          <h6 class="mb-2 loginheading">Swimming Pool Kurukshetra</h6>

          @if ($errors->any())

          <div class="alert alert-danger">

            {{ $errors->first() }}

          </div>

          @endif

          <form method="POST" action="{{ route('loginsubmit') }}">

            @csrf

            <div class="mb-3">

              <input

                type="text"

                class="form-control rounded-pill"

                placeholder="Username"

                name="username"

                required />

            </div>

            <div class="mb-2 position-relative">

              <input

                type="password"

                class="form-control rounded-pill"

                name="password"

                placeholder="Password"

                required />

            </div>

            <div class="text-end mb-3 d-flex justify-content-between w-100 bg-light">

              <a

                href="{{ route('forgotpassword') }}"

                class="small text-decoration-none text-primary text-decoration-underline forgotpassword">Forgot Password</a>

              <a href='#' class="small text-decoration-none text-primary text-decoration-underline forgotpassword">Not Your Store?</a>

            </div>

            <button type="submit" class="btn btn-primary rounded-pill py-2 px-2 signin">

              Sign in

            </button>

            <div class="d-flex justify-content-between mt-3">
              <p class="small text-decoration-none text-primary forgotpassword text-dark">New to SportsERP?</p>
              <a href="" class="small text-decoration-none text-primary text-decoration-underline forgotpassword">Signup To Continue</a>
            </div>

          </form>

        </div>

      </div> -->

      <div class="col-md-5 d-flex justify-content-center align-items-center flex-column">
        <div class="h-100 d-flex flex-column">

          <div class="d-flex align-items-center flex-grow-1">

            <div class="login-card text-center">

              <img src="https://swimmingspoool.v4masters.com/public/images/loginlogo.png" alt="Swimming Icon" class="logo-img mb-2">

              <h6 class="mb-2 loginheading px-5">Swimming Pool Kurukshetra</h6>


              <form method="POST" action="{{ route('loginsubmit') }}">
              @csrf
                <!-- <input type="hidden" name="_token" value="qQlO28mp02UQZ3dXyoN94VwhQ0Tluqlqns9RBpQQ" autocomplete="off"> -->
                <div class="mb-3">

                  <input type="text" class="form-control rounded-pill" placeholder="Username" name="username" required>

                </div>

                <!-- <div class="mb-2 position-relative">

                  <input type="password" class="form-control rounded-pill" name="password" placeholder="Password" required="" id="pwd">
                  <span class="input-group-text" id="togglePassword"><i class="bi bi-eye-fill"></i></span>

                </div> -->

                <div class="input-group mb-2">
                  <input
                    type="password"
                    class="form-control rounded-0 rounded-start-pill border-end-0"
                    name="password"
                    placeholder="Password"
                    required
                    id="pwd">
                  <button
                    class="btn bg-white ms-n5 rounded-0 rounded-end-pill border-start-0"
                    type="button"
                    id="togglePassword">
                    <i class="bi bi-eye-slash-fill text-secondary"></i>
                  </button>
                </div>

                <div class="text-end mb-3 d-flex justify-content-between w-100 bg-light">

                  <a href="https://swimmingspoool.v4masters.com/public/forgotpassword" class="small text-decoration-none text-primary text-decoration-underline forgotpassword">Forgot Password</a>

                  <a href="#" class="small text-decoration-none text-primary text-decoration-underline forgotpassword">Not Your Store?</a>

                </div>

                <button type="submit" class="btn btn-primary rounded-pill py-2 px-2 signin">

                  Sign in

                </button>

                <div class="d-flex justify-content-between mt-3 px-4">
                  <p class="small text-decoration-none text-primary forgotpassword text-secondary">New to SportsERP?</p>
                  <a href="" class="small text-decoration-none text-primary text-decoration-underline forgotpassword">Signup To Continue</a>
                </div>

              </form>

            </div>
          </div>
          <div class="d-flex justify-content-end w-100 p-3 px-0">
            <p>Powered by <a href="https://swimmingpoolzirakpur.vasyerp.com/" target="_blank" class="text-decoration-underline">SportsERP</a></p>
          </div>
        </div>
      </div>

    </div>

  </div>

  <script>
    const togglePassword = document
      .querySelector('#togglePassword');
    const password = document.querySelector('#pwd');
    togglePassword.addEventListener('click', () => {
      const type = password
        .getAttribute('type') === 'password' ?
        'text' : 'password';
      password.setAttribute('type', type);
      // Toggle the eye and bi-eye icon
      togglePassword.innerHTML =
        togglePassword.innerHTML ===
        '<i class="bi bi-eye-fill text-secondary"></i>' ?
        '<i class="bi bi-eye-slash-fill text-secondary"></i>' :
        '<i class="bi bi-eye-fill text-secondary"></i>';
    });
  </script>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
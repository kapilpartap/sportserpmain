<!DOCTYPE html>

<html lang="en">

<head>

  <meta charset="UTF-8" />

  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Forgot Password - Swimming Pool Kurukshetra</title>

  @include('includes.header_script')

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>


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

  .iti.iti--allow-dropdown.iti--separate-dial-code {
    width: 100% !important;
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



      <!-- Right Forgot Password Section -->

      <div class="col-md-5 d-flex justify-content-center align-items-center flex-column">
        <div class="h-100 d-flex flex-column">

          <div class="d-flex align-items-center flex-grow-1">

            <div class="login-card text-center">

              <img

                src={{asset ('images/loginlogo.png') }}

                alt="Swimming Icon"

                class="logo-img mb-2" />

              <h6 class="mb-3 loginheading">Forgot Password</h6>



              <!-- Radio Buttons -->

              <div class="d-flex justify-content-between mb-3 px-2">

                <div class="form-check">

                  <input

                    class="form-check-input"

                    type="radio"

                    name="recoveryOption"

                    id="mobileOption"

                    value="mobile"

                    checked />

                  <label class="form-check-label" for="mobileOption">Mobile No.</label>

                </div>

                <div class="form-check">

                  <input

                    class="form-check-input"

                    type="radio"

                    name="recoveryOption"

                    id="emailOption"

                    value="email" />

                  <label class="form-check-label" for="emailOption">Email ID</label>

                </div>

                <div class="form-check">

                  <input

                    class="form-check-input"

                    type="radio"

                    name="recoveryOption"

                    id="usernameOption"

                    value="username" />

                  <label class="form-check-label" for="usernameOption">Username</label>

                </div>

              </div>



              <!-- Input Section -->

              <!-- Mobile Input (with dropdown) -->

              <div id="mobileInput" class="mb-3 rounded-pill overflow-hidden">

                <!-- <div class="input-group-round"> -->

                <!-- <span class="input-group-text-round dropdown-wrapper border-0 rounded-0">

                <select id="countryCode" class="form-select-round no-arrow border-0 rounded-0">

                  <option value="+91">🇮🇳 +91</option>

                  <option value="+1">🇺🇸 +1</option>

                  <option value="+44">🇬🇧 +44</option>

                </select>

              </span> -->



                <input
                  type="tel"
                  id="mobileField"
                  class="form-control-round border-0 rounded-pill w-100"
                  placeholder="Enter Mobile No" />


                <!-- </div> -->




              </div>



              <!-- Email/Username Input -->

              <div id="otherInput" class="mb-3 hidden">

                <input

                  type="text"

                  class="form-control rounded-pill"

                  id="otherField"

                  placeholder="Enter Email ID" />

              </div>



              <!-- Back to Login -->

              <div class="text-end mb-3">

                <a

                  href="loginpage.html"

                  class="forgotpassword text-decoration-none">Back To Login</a>

              </div>



              <!-- Continue Button -->

              <button

                type="submit"

                class="btn btn-primary rounded-pill py-2 px-2 signin">

                Continue

              </button>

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
    const mobileInput = document.getElementById("mobileInput");

    const otherInput = document.getElementById("otherInput");

    const otherField = document.getElementById("otherField");



    function toggleInputField(type) {

      if (type === "mobile") {

        mobileInput.classList.remove("hidden");

        otherInput.classList.add("hidden");

      } else {

        mobileInput.classList.add("hidden");

        otherInput.classList.remove("hidden");



        if (type === "email") {

          otherField.placeholder = "Enter Email ID";

        } else if (type === "username") {

          otherField.placeholder = "Enter Username";

        }

      }

    }



    document.querySelectorAll("input[name='recoveryOption']").forEach((radio) => {

      radio.addEventListener("change", (e) => {

        toggleInputField(e.target.value);

      });

    });



    // Initialize default view

    toggleInputField("mobile");
  </script>



  @include('includes.footer_script')

</body>

<script>
  const input = document.querySelector("#mobileField");
  window.intlTelInput(input, {
    initialCountry: "in", // India as default
    separateDialCode: true,
    preferredCountries: ["in", "us", "gb"],
    utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
  });
</script>


</html>
<nav class="d-flex bg-primary justify-content-between align-items-center position-fixed upper_nav z-3">


        <div class="nav-left d-flex h-100 justify-content-between align-items-center">
          <div class="profile_bar d-flex align-items-center justify-content-between px-2 border-0">

            <div class="dropdown ms-2" onclick="toggleSidebar()">
              <img src="{{ asset('images/hamburger.png') }}" alt="">
            </div>
            <div class="d-flex align-items-center profile_details">
              <div class="logo_container overflow-hidden">
                <img src="{{ asset('images/logo.png') }}" alt="profie">
              </div>
              <h1 class="fs-5 ps-1 mb-0 text-white">Sports 360</h1>
            </div>
          </div>
          <div class="d-none">
            <i class="fa-solid fa-magnifying-glass fs-6 text-white m-1"></i>
            <p class="text-white fs-7 pb-1">Quick search</p>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <div class="form-check form-check-inline m-0">
            <input class="form-check-input text-white" type="radio" name="orderType" id="walkIn" value="walkIn" checked>
            <label class="form-check-label text-white me-2" for="walkIn">Walk In</label>
          </div>
          <div class="form-check form-check-inline m-0">
            <input class="form-check-input" type="radio" name="orderType" id="delivery" value="delivery">
            <label class="form-check-label text-white me-2" for="delivery">Delivery</label>
          </div>
          <label for="salesman" class=" me-1 text-white">Salesman:</label>
          <select class="form-select form-select-sm w-auto px-2" id="salesman" style="width: 150px; ">
            <option>Swimming Pool Kurukshtra</option>
            <option>TESTEMPLOYEE </option>
          </select>
          <!-- Bootstrap Dropdown -->
          <!-- <div class="dropdown">
            <button id="dropdown-button" class="btn border-0 p-1 d-flex justify-content-center align-items-center"
              type="button" data-bs-toggle="dropdown" aria-expanded="false"
              style="height: 30px; width: 30px; background-color: rgba(255, 0, 0, 0); filter: brightness(2);">
              <img src="assets/images/customer-call.svg" alt="" style="height: 100%; width: 100%;">
            </button>

            <div class="dropdown-menu p-3 rounded-4 shadow" style="min-width: 250px;">
              <div>📞 +91 8000877644</div>
              <hr class="my-2">
              <div>✉️ support@vasyerp.com</div>
              <hr class="my-2">
              <div>🕒 9:00 AM – 9:00 PM (IST)</div>
              <hr class="my-2">
              <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#callbackModal">
                Request A Callback
              </button>
            </div>
          </div> -->
          <div class="dropdown">
            <button id="dropdown-button" class="btn border-0 p-1 d-flex justify-content-center align-items-center"
              type="button" data-bs-toggle="dropdown" aria-expanded="false"
              style="height: 30px; width: 30px; background-color: rgba(255, 0, 0, 0); filter: brightness(2); width:max-content;">
              <img src="{{ asset('images/customer-call.svg') }}" alt="" style="height: 100%; width: 100%;" class="me-2">
              <p class="text-white fs-7 fw-normal" style="min-width: max-content;">Support desk</p>
            </button>

            <div class="dropdown-menu p-3 rounded-4 shadow" style="min-width: 250px;">
              <div>📞 +91 8000877644</div>
              <hr class="my-2">
              <div>✉️ support@vasyerp.com</div>
              <hr class="my-2">
              <div>🕒 9:00 AM – 9:00 PM (IST)</div>
              <hr class="my-2">
              <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#callbackModal">
                Request A Callback
              </button>
            </div>
          </div>


        </div>



        <div class="nav-right d-flex h-100 g-1">
          <div class="d-none d-md-flex align-items-center ">
          <div class="bg-primary p-3 d-flex align-items-center justify-content-center rounded-0 rounded" style="max-width: 900px;">

<div class="text-white me-4 fs-6">
  <i class="fas fa-wifi"></i>
</div>


<div class="d-flex">
  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0">
    <i class="fas fa-print"></i>
  </button>


  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0" data-bs-toggle="offcanvas" data-bs-target="#NavSettingsModal">
    <i class="fas fa-cog"></i>
  </button>

  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0" data-bs-toggle="offcanvas" data-bs-target="#productOffcanvas">

    <i class="fas fa-cubes"></i>
  </button>


  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0" data-bs-toggle="modal" data-bs-target="#discardModal">
    <i class="fas fa-trash-alt"></i>
  </button>


  <!-- Puzzle Piece Icon (using fa-puzzle-piece for a similar look) -->
  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0">
    <i class="fas fa-puzzle-piece"></i>
  </button>


  <!-- fullscreen -->
  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0" onclick="toggleFullscreen()">
    <i class="fa-solid fa-expand"></i>
  </button>



  <!-- Times (X) Icon -->
  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0">
    <i class="fas fa-times"></i>
  </button>

  <!-- Right Arrow Icon -->
  <button class="icon-box-size bg-dark d-flex justify-content-center align-items-center text-white fs-7 me-1 rounded-2 border-0">
    <i class="fas fa-arrow-right"></i>
  </button>
</div>
</div>
          </div>

        </div>

      </nav>
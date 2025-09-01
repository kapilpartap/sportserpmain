<!--<nav class="d-flex bg-primary justify-content-between align-items-center position-fixed nav ">-->


<style>
  #notificationDropdown {
    background-color: #f5f9fc;
  }

  /* Hide scrollbar for Chrome, Safari and Edge */
  #notificationDropdown::-webkit-scrollbar {
    display: none;
  }

  /* Hide scrollbar for Firefox */
  #notificationDropdown {
    scrollbar-width: none;
  }

  .notification_dot {
    background-color: rgb(137, 137, 137);
  }

  .notification_icon {
    color: rgb(137, 137, 137);
  }

  .notification_text {
    color: rgb(137, 137, 137);
  }


  #notificationDropdown .notification_item .border-bottom:hover .notification_icon,
  #notificationDropdown .notification_item .border-bottom:hover .notification_text {
    color: rgb(85, 85, 85) !important;
  }

  #notificationDropdown .notification_item .border-bottom:hover .notification_dot {
    background-color: rgb(58, 58, 58) !important;
  }

  #notificationDropdownIcon img {
    filter: invert(100%) brightness(200%);
  }
</style>

<style>
  .modal.modal-right .modal-dialog {
    position: fixed;
    margin: auto;
    right: 0;
    top: 0;
    bottom: 0;
    height: 100%;
    transform: translateX(100%);
    transition: transform 0.3s ease-out;
    /* z-index: 9999 !important; */
  }

  .modal.modal-right.show .modal-dialog {
    transform: translateX(0);
    /* z-index: 9999 !important; */
  }

  .modal.modal-right .modal-content {
    height: 100%;
    border-radius: 0;
  }

  .modal.modal-right {
    z-index: 1060;
    /* higher than backdrop */
  }

  .modal.modal-right .modal-dialog {
    position: fixed;
    margin: auto;
    right: 0;
    top: 0;
    bottom: 0;
    height: 100%;
    transform: translateX(100%);
    transition: transform 0.3s ease-out;
  }

  .modal.modal-right.show .modal-dialog {
    transform: translateX(0);
  }

  .modal.modal-right .modal-content {
    height: 100%;
    border-radius: 0;
  }

  /* .modal-backdrop {
        display: none !important;
    } */

  #closeSideModal {

    left: -29px;
    background-color: white;
    opacity: 1;
    border-radius: 0;
    padding: 7px;
    cursor: pointer;
  }

  .quick_search_dropdown .fs-7 {
    width: max-content;
  }
</style>

<nav class="d-flex bg-primary justify-content-between align-items-center position-fixed  upper_nav ">

  <!-- Quick Action Dropdown -->
  <!--<div class="dropdown quick_search_container d-lg-flex align-items-center justify-content-center">-->
  <!--  <a class="d-flex align-items-center text-white text-decoration-none" href="#" role="button"-->
  <!--    id="quickSearchDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-backdrop="true">-->
  <!--    <img src="assets/images/quick_search.png" alt="" height="16px" class="pe-2"-->
  <!--      style="filter: invert(100%) brightness(200%)">-->
  <!--    <p class="mb-0 fs-7">Quick Action</p>-->
  <!--    <i class="fa-solid fa-chevron-down fs-8 text-white m-1"></i>-->
  <!--  </a>-->

    <!-- Dropdown Menu -->
  <!--  <div class="dropdown-menu p-0 shadow mt-3" aria-labelledby="quickSearchDropdown"-->
  <!--    style="min-width: 600px;">-->
  <!--    <div class="quick_search_dropdown bg-white position-absolute p-3 shadow d-flex"-->
  <!--      style="display: flex; gap: 100px;">-->

  <!--      <div class="column">-->
  <!--        <div class="fs-7 mb-3 me-4 fw-bold">Sales</div>-->
  <!--        <div class="fs-7 mb-3 me-4">- Invoice</div>-->
  <!--        <div class="fs-7 mb-3 me-4">- Credit Note</div>-->
  <!--      </div>-->

  <!--      <div class="column">-->
  <!--        <div class="fs-7 mb-3 me-4 fw-bold">Bank/Cash</div>-->
  <!--        <div class="fs-7 mb-3 me-4">- Bank</div>-->
  <!--        <div class="fs-7 mb-3 me-4">- BankTransaction</div>-->
  <!--        <div class="fs-7 mb-3 me-4">- Receipt</div>-->
  <!--        <div class="fs-7 mb-3 me-4">- Payment</div>-->
  <!--      </div>-->

  <!--      <div class="column">-->
  <!--        <div class="fs-7  mb-3 me-4 fw-bold">Purchase</div>-->
  <!--        <div class="fs-7  mb-3 me-4">- Supplier Bill</div>-->
  <!--        <div class="fs-7  mb-3 me-4">- Debit Note</div>-->
  <!--      </div>-->

  <!--      <div class="column">-->
  <!--        <div class="fs-7  mb-3 me-4 fw-bold">Contact</div>-->
  <!--        <div class="fs-7  mb-3 me-4">- Contact</div>-->
  <!--      </div>-->

  <!--      <div class="column">-->
  <!--        <div class="fs-7  mb-3 me-4 fw-bold">Inventory</div>-->
  <!--        <div class="fs-7  mb-3 me-4">- Product</div>-->
  <!--        <div class="fs-7  mb-3 me-4">- Stock Transfer</div>-->
  <!--        <div class="fs-7  mb-3 me-4">- Price Master</div>-->
  <!--      </div>-->

  <!--    </div>-->
  <!--  </div>-->
  <!--</div>-->
  <div></div>

  <div class="nav-right d-flex h-100 g-1">

    <div class="d-none d-md-flex align-items-center ritishnav">
      <!-- <div class="d-none d-md-flex align-items-center ritishnav" style="gap: 25px;"> -->

      <!-- <div class="d-flex align-items-center" style="gap: 8px;">

        <img src={{asset ('images/callicon.png') }} alt=""

          style="width:25px; height:25px; filter: brightness(0) invert(1);">

        <p class="fw-bold text-white mb-0" style="margin: 0; padding: 0;">

          +91 9484950144 (Mon to Sun: 9:00 AM - 9:00 PM)

        </p>

      </div> -->

      <div class="dropdown">
        <button id="dropdown-button"
          class="btn border-0 p-1 d-flex justify-content-center align-items-center" type="button"
          data-bs-toggle="dropdown" aria-expanded="false"
          style="height: 30px; width: 30px; background-color: rgba(255, 0, 0, 0); filter: brightness(2); width:max-content;">
          <img src={{asset ('images/healthicons_call-centre.png') }} alt="" class="mx-1">
          <p class="fw-bold mx-1 text-white">+91 9484950144 (Mon to Sun: 9:00 AM - 9:00 PM)</p>
        </button>

        <div class="dropdown-menu p-3 rounded-4 shadow" style="min-width: 250px;">
          <div>📞 +91 8000877644</div>
          <hr class="my-2">
          <div>✉️ support@vasyerp.com</div>
          <hr class="my-2">
          <div>🕒 9:00 AM – 9:00 PM (IST)</div>
          <hr class="my-2">
          <button class="btn btn-primary w-100" data-bs-toggle="modal"
            data-bs-target="#callbackModal">
            Request A Callback
          </button>
        </div>
      </div>



      <!-- <div class="year_stamp bg-white px-3 py-2 rounded">

        <p class="fs-8 mb-0">2025-2026</p>

      </div> -->

      <div class="year_stamp_container px-2 d-flex align-items-end dropdown">
        <div class="year_stamp bg-white px-3 py-2 rounded dropdown-toggle-no-caret"
          id="yearDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <p class="fs-8" id="selectedYear">2025-2026</p>
        </div>

        <div class="year_stamp_dropdown_container dropdown-menu shadow p-0"
          aria-labelledby="yearDropdown" style="min-width: unset;">
          <ul>
            <li
              class="fs-8 max-content d-flex justify-content-center align-items-center">
              <a class="dropdown-item d-flex align-items-center p-1 px-2" href="#">
                <img src={{asset ('images/calender.png') }} alt="" height="10"
                  class="me-1">2023-2024
              </a>
            </li>
            <li
              class="fs-8 max-content d-flex justify-content-center align-items-center">
              <a class="dropdown-item d-flex align-items-center p-1 px-2" href="#">
                <img src={{asset ('images/calender.png') }} alt="" height="10"
                  class="me-1">2024-2025
              </a>
            </li>
            <li
              class="fs-8 max-content d-flex justify-content-center align-items-center">
              <a class="dropdown-item d-flex align-items-center p-1 px-2" href="#">
                <img src={{asset ('images/calender.png') }} alt="" height="10"
                  class="me-1">2025-2026
              </a>
            </li>
          </ul>
        </div>
      </div>
      <!--<i class="fa-solid fa-magnifying-glass fs-6 text-white m-1" data-bs-toggle="modal"-->
      <!--  data-bs-target="#sideModal"></i>-->

      <!-- Notification Dropdown -->
      <div class="dropdown">
        <!-- Trigger -->
        <div class="notification p-2 mx-1" role="button" id="notificationDropdownIcon"
          data-bs-toggle="dropdown" aria-expanded="false">
          <img src={{asset ('images/Notification.png') }} alt="Notifications" height="20px">
        </div>

        <!-- Dropdown Menu -->
        <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notificationDropdownIcon"
          style="width: 500px; max-height: 400px; overflow-y: auto;" id="notificationDropdown">

          <!-- Header with Close Button -->
          <div class="d-flex justify-content-between align-items-center bg-primary text-white px-3 py-2 position-sticky top-0 w-100"
            style="z-index: 10;">
            <span>Notifications</span>
            <div>
              <a href="#" class="text-white small me-3">All Notifications</a>
              <button type="button" class="btn-close btn-close-white"
                data-bs-toggle="dropdown" aria-label="Close"></button>
            </div>
          </div>

          <!-- Example Items -->
          <a href="#" class="text-decoration-none notification_item">
            <div class="d-flex align-items-center px-3 py-2 border-bottom text-wrap">
              <!-- Left Icon -->
              <div class="me-4 flex-shrink-0">
                <i class="fa-solid fa-cart-shopping fs-4 notification_icon"></i>
              </div>

              <!-- Text -->
              <div class="flex-grow-1 text-wrap notification_text"
                style="white-space: normal;">
                <div class="fw-normal fs-7">
                  Receivable of Rs. 4299.00 against 5 POS Sales from 5 Customers.
                </div>
                <small class="text-muted fs-8 ">20 Aug 2025, 6:00 am</small>
              </div>

              <!-- Right Info -->
              <div class="d-flex  align-items-center ms-2 flex-shrink-0">
                <div class="small text-muted mx-3">4 hr</div>
                <span class="d-inline-block rounded-circle notification_dot"
                  style="width:8px; height:8px;"></span>
              </div>
            </div>
          </a>

          <a href="#" class="text-decoration-none notification_item">
            <div class="d-flex align-items-center px-3 py-2 border-bottom text-wrap">
              <!-- Left Icon -->
              <div class="me-4 flex-shrink-0">
                <i class="fa-solid fa-cart-shopping fs-4 notification_icon"></i>
              </div>

              <!-- Text -->
              <div class="flex-grow-1 text-wrap notification_text"
                style="white-space: normal;">
                <div class="fw-normal fs-7">
                  Receivable of Rs. 4299.00 against 5 POS Sales from 5 Customers.
                </div>
                <small class="text-muted fs-8 ">20 Aug 2025, 6:00 am</small>
              </div>

              <!-- Right Info -->
              <div class="d-flex  align-items-center ms-2 flex-shrink-0">
                <div class="small text-muted mx-3">4 hr</div>
                <span class="d-inline-block rounded-circle notification_dot"
                  style="width:8px; height:8px;"></span>
              </div>
            </div>
          </a>

          <a href="#" class="text-decoration-none notification_item">
            <div class="d-flex align-items-center px-3 py-2 border-bottom text-wrap">
              <!-- Left Icon -->
              <div class="me-4 flex-shrink-0">
                <i class="fa-solid fa-cart-shopping fs-4 notification_icon"></i>
              </div>

              <!-- Text -->
              <div class="flex-grow-1 text-wrap notification_text"
                style="white-space: normal;">
                <div class="fw-normal fs-7">
                  Receivable of Rs. 4299.00 against 5 POS Sales from 5 Customers.
                </div>
                <small class="text-muted fs-8 ">20 Aug 2025, 6:00 am</small>
              </div>

              <!-- Right Info -->
              <div class="d-flex  align-items-center ms-2 flex-shrink-0">
                <div class="small text-muted mx-3">4 hr</div>
                <span class="d-inline-block rounded-circle notification_dot"
                  style="width:8px; height:8px;"></span>
              </div>
            </div>
          </a>

          <a href="#" class="text-decoration-none notification_item">
            <div class="d-flex align-items-center px-3 py-2 border-bottom text-wrap">
              <!-- Left Icon -->
              <div class="me-4 flex-shrink-0">
                <i class="fa-solid fa-cart-shopping fs-4 notification_icon"></i>
              </div>

              <!-- Text -->
              <div class="flex-grow-1 text-wrap notification_text"
                style="white-space: normal;">
                <div class="fw-normal fs-7">
                  Receivable of Rs. 4299.00 against 5 POS Sales from 5 Customers.
                </div>
                <small class="text-muted fs-8 ">20 Aug 2025, 6:00 am</small>
              </div>

              <!-- Right Info -->
              <div class="d-flex  align-items-center ms-2 flex-shrink-0">
                <div class="small text-muted mx-3">4 hr</div>
                <span class="d-inline-block rounded-circle notification_dot"
                  style="width:8px; height:8px;"></span>
              </div>
            </div>
          </a>

          <a href="#" class="text-decoration-none notification_item">
            <div class="d-flex align-items-center px-3 py-2 border-bottom text-wrap">
              <!-- Left Icon -->
              <div class="me-4 flex-shrink-0">
                <i class="fa-solid fa-cart-shopping fs-4 notification_icon"></i>
              </div>

              <!-- Text -->
              <div class="flex-grow-1 text-wrap notification_text"
                style="white-space: normal;">
                <div class="fw-normal fs-7">
                  Receivable of Rs. 4299.00 against 5 POS Sales from 5 Customers.
                </div>
                <small class="text-muted fs-8 ">20 Aug 2025, 6:00 am</small>
              </div>

              <!-- Right Info -->
              <div class="d-flex  align-items-center ms-2 flex-shrink-0">
                <div class="small text-muted mx-3">4 hr</div>
                <span class="d-inline-block rounded-circle notification_dot"
                  style="width:8px; height:8px;"></span>
              </div>
            </div>
          </a>

          <a href="#" class="text-decoration-none notification_item">
            <div class="d-flex align-items-center px-3 py-2 border-bottom text-wrap">
              <!-- Left Icon -->
              <div class="me-4 flex-shrink-0">
                <i class="fa-solid fa-cart-shopping fs-4 notification_icon"></i>
              </div>

              <!-- Text -->
              <div class="flex-grow-1 text-wrap notification_text"
                style="white-space: normal;">
                <div class="fw-normal fs-7">
                  Receivable of Rs. 4299.00 against 5 POS Sales from 5 Customers.
                </div>
                <small class="text-muted fs-8 ">20 Aug 2025, 6:00 am</small>
              </div>

              <!-- Right Info -->
              <div class="d-flex  align-items-center ms-2 flex-shrink-0">
                <div class="small text-muted mx-3">4 hr</div>
                <span class="d-inline-block rounded-circle notification_dot"
                  style="width:8px; height:8px;"></span>
              </div>
            </div>
          </a>

          <a href="#" class="text-decoration-none notification_item">
            <div class="d-flex align-items-center px-3 py-2 border-bottom text-wrap">
              <!-- Left Icon -->
              <div class="me-4 flex-shrink-0">
                <i class="fa-solid fa-cart-shopping fs-4 notification_icon"></i>
              </div>

              <!-- Text -->
              <div class="flex-grow-1 text-wrap notification_text"
                style="white-space: normal;">
                <div class="fw-normal fs-7">
                  Receivable of Rs. 4299.00 against 5 POS Sales from 5 Customers.
                </div>
                <small class="text-muted fs-8 ">20 Aug 2025, 6:00 am</small>
              </div>

              <!-- Right Info -->
              <div class="d-flex  align-items-center ms-2 flex-shrink-0">
                <div class="small text-muted mx-3">4 hr</div>
                <span class="d-inline-block rounded-circle notification_dot"
                  style="width:8px; height:8px;"></span>
              </div>
            </div>
          </a>



        </div>
      </div>


      <!--<a href="#"><img src={{asset ('images/pos.png') }} alt="" class="mx-1"></a>-->

      <!-- <div class="notification p-2 me-3">

        <img src={{asset ('images/Notification.png') }} alt="">

      </div> -->



      <div class="profile_details d-flex align-items-center dropdown">

        <div class="image_container rounded-circle overflow-hidden me-3 ms-2" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">

          <img src={{asset ('images/07fd4b021b913b8a47a365bfef36598790a687fe_(1).jpg') }} alt="profile">

        </div>

        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown" style="width: 250px;">

          <li>

            <h6 class="dropdown-header">

              {{ Auth::user()->name ?? 'Guest' }}

            </h6>

          </li>

          <li>

            <p class="dropdown-item-text text-muted small">

              {{ Auth::user()->email ?? 'No email' }}

            </p>

          </li>



          <li>
            <hr class="dropdown-divider">
          </li>

          <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>My Profile</a></li>

          <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Change Password</a></li>

          <li>
            <hr class="dropdown-divider">
          </li>

          <li>

            <form method="POST" action="{{ route('logout') }}">

              @csrf

              <button type="submit" class="dropdown-item text-danger">

                <i class="fas fa-sign-out-alt me-2"></i>Logout

              </button>

            </form>

          </li>



        </ul>

      </div>





    </div>





  </div>



</nav>




<!-- Request Callback modal -->
<div class="modal fade" id="callbackModal" tabindex="-1" aria-labelledby="callbackModalLabel"
  aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">

    <div class="modal-content p-3 rounded-0">
      <div class="modal-header border-0 pb-0 pt-1">
        <h4 class="modal-title w-100 text-center fs-3 fw-medium" id="callbackModalLabel">Talk To Our
          Expert
        </h4>
        <button type="button"
          class="opacity-100 d-flex justify-content-center align-items-center border-0 rounded-circle"
          data-bs-dismiss="modal" aria-label="Close"
          style="position: absolute;right: -14px;top: -13px;background-color: #00a6ff;color: white;width: 30px;height: 30px;">
          <i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="text-center mb-3">
        <p class="mb-0 fs-5">Fill In Your Info - We'll Reach Out Shortly</p>
      </div>
      <div class="modal-body pt-0">
        <form>
          <div class="mb-3">
            <label for="businessName" class="form-label">Business
              Name</label>
            <input type="text" class="form-control" id="businessName"
              value="Swimming Pool Kurukshetra" disabled>
          </div>
          <div class="mb-3">
            <label for="contactName" class="form-label">Contact Name</label>
            <input type="text" class="form-control" id="contactName"
              value="Swimming Pool Kurukshetra">
          </div>
          <div class="mb-3">
            <label for="contactNo" class="form-label">Contact No.</label>
            <input type="tel" class="form-control" id="contactNo" value="9729336491">
          </div>
          <div class="mb-3">
            <label for="notes" class="form-label">Notes</label>
            <textarea class="form-control" id="notes" placeholder="Notes"></textarea>
          </div>
          <button type="submit" class="btn btn-info text-white w-100">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>


<div class="modal fade modal-right" id="sideModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <button type="button" class="btn-close  position-absolute top-0" data-bs-dismiss="modal"
      aria-label="Close" id="closeSideModal"></button>
    <div class="modal-content">

      <!-- Header -->
      <!-- <div class="modal-header">
                    <h5 class="modal-title">Side Modal</h5>
                    
                </div> -->

      <!-- Body -->
      <div class="modal-body">
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Search">
          <small class="text-danger">Minimum 3 Character Required</small>
        </div>
      </div>

    </div>
  </div>
</div>



<script>
  const dropdownTrigger = document.querySelector('[data-bs-toggle="dropdown"]');
  const dropdown = new bootstrap.Dropdown(dropdownTrigger, {
    backdrop: true // 👈 backdrop enable
  });
</script>
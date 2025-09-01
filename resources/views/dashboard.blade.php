<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=VT323&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <link
    href="https://fonts.googleapis.com/css2?family=Crimson+Pro:ital,wght@0,200..900;1,200..900&family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Jost:ital,wght@0,100..900;1,100..900&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&family=Outfit:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=VT323&display=swap"
    rel="stylesheet">
    <title>Dashboard</title>
</head>

<body>
    <div class="d-flex min-vh-100">
        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->
           @include('includes.sidebar')
        <!--</div>-->

        <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">
           @include('includes.header')
            <div class="sss d-flex flex-grow-1 w-100">
                <div class="container">
                    <div class="row g-4 py-4">

                        <div class="col-md-6">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h5 class="card-title mb-3 fs-5">Company Facts</h5>
                                    <h5 class="card-sub-title fs-6">Employee</h5>
                                    <div class="canvas_container d-flex justify-content-center align-items-center p-3">
                                        <div class="prev_arrow_container">
                                            <i class="fa-solid fa-chevron-left fs-5 text-primary"></i>
                                        </div>
                                        <canvas id="companyChart" class="card_canvas m-2"></canvas>
                                        <div class="prev_arrow_container">
                                            <i class="fa-solid fa-chevron-right fs-5 text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card shadow-sm border-0">
                                <div class="card-body">
                                    <h5 class="card-title mb-3 fs-5">Statistics</h5>
                                    <h5 class="card-sub-title fs-6 invisible">stats</h5>
                                    <div class="canvas_container d-flex justify-content-center align-items-center p-3">
                                        <div class="prev_arrow_container">
                                            <i class="fa-solid fa-chevron-left fs-5 text-primary"></i>
                                        </div>
                                        <canvas id="donutChart" class="card_canvas m-2"></canvas>
                                        <div class="prev_arrow_container">
                                            <i class="fa-solid fa-chevron-right fs-5 text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Assigned Risks</h5>
                                    <p class="text-muted">No risks assigned yet.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title">Assigned Action Items</h5>
                                    <p class="text-muted">No action items assigned yet.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--<div class="widgets p-3">-->
                <!--    <div class="d-flex justify-content-end mb-3 ">-->
                <!--        <button-->
                <!--            class=" btn btn-primary rounded-pill px-3 mt-2 add_widget_button d-flex justify-content-center align-items-center">+-->
                <!--            <span>Add widget</span></button>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
        </div>





    </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>



</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create New Branch</title>
  @include('includes.header_script')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <!-- <link rel="stylesheet" href="menu.css"> -->
</head>

<style>
  p{
    margin-bottom: 0;
  }
</style>

<body>
  <div class="d-flex min-vh-100">



        <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->
         @include('includes.sidebar')
        <!--</div>-->

    <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">
      @include('includes.header')
      <div class="sss d-flex flex-grow-1 w-100 justify-content-center w-100">
        <div class="main-content w-100">
          <div class="container-fluid pt-3">
           <div class="custom-wrapper">
            <div class="container mt-5">
  <h2 class="mb-4">Add Branch Details</h2>
  @error('name')
  <div class="text-danger">{{ $message }}</div>
@enderror
 <form method="POST" action="{{ route('branches_store') }}">
    @csrf

    <!-- Row 1: Branch Name & Address -->

    <div class="row mb-4">
  <div class="col-md-3">
    <label for="outlet_type" class="form-label">Outlet Type</label>
    <input type="text" class="form-control" name="outlet_type" placeholder="e.g., Branch">
  </div>
  <div class="col-md-3">
    <label for="name" class="form-label">Name *</label>
    <input type="text" class="form-control" name="name" required>
  </div>
  <div class="col-md-3">
    <label for="display_name" class="form-label">Display Name *</label>
    <input type="text" class="form-control" name="display_name" required>
  </div>
  <div class="col-md-3">
    <label for="contact_name" class="form-label">Contact Name</label>
    <input type="text" class="form-control" name="contact_name">
  </div>
</div>

<div class="row mb-4">
  <div class="col-md-3">
    <label for="mobile_no" class="form-label">Mobile No. *</label>
    <input type="text" class="form-control" name="mobile_no" required>
  </div>
  <div class="col-md-3">
    <label for="telephone" class="form-label">Telephone No.</label>
    <input type="text" class="form-control" name="telephone">
  </div>
  <div class="col-md-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" name="email">
  </div>
  <div class="col-md-3">
    <label for="username" class="form-label">User Name</label>
    <input type="text" class="form-control" name="username" required>
  </div>
</div>
<div class="row mb-4">
<div class="col-md-3">
  <label for="password" class="form-label">Password</label>
  <input type="password" class="form-control" name="password" placeholder="Enter a password" required>
</div>
<div class="col-md-3">
  <label for="year_interval" class="form-label">Year Interval</label>
  <select class="form-select" name="year_interval" id="year_interval" required>
    <option disabled selected>Select Year Interval</option>
    <option value="2023–2024">2023–2024</option>
    <option value="2024–2025">2024–2025</option>
    <option value="2025–2026">2025–2026</option>
    <option value="2026–2027">2026–2027</option>
    <option value="2027–2028">2027–2028</option>
    <option value="2028–2029">2028–2029</option>
  </select>
</div>

<div class="col-md-3">
    <label for="gst_type" class="form-label">GST Type</label>
    <select class="form-select" name="gst_type">
      <option>UnRegistered</option>
      <option>Registered</option>
    </select>
  </div>
  <div class="col-md-3">
    <label for="gstin" class="form-label">GSTIN</label>
    <input type="text" class="form-control" name="gstin">
  </div>
</div>


  <!-- PAN, TAN, Website -->
  <div class="row mb-4">
    <div class="col-md-3">
      <label for="pan_no" class="form-label">PAN No.</label>
      <input type="text" class="form-control" name="pan_no" placeholder="PAN No.">
    </div>
    <div class="col-md-3">
      <label for="tan_no" class="form-label">TAN No.</label>
      <input type="text" class="form-control" name="tan_no" placeholder="TAN No.">
    </div>
    <div class="col-md-3">
      <label for="website" class="form-label">Website</label>
      <input type="text" class="form-control" name="website" placeholder="Website">
    </div>
    <div class="col-md-3 d-flex align-items-end">
    <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" name="has_fssai" id="has_fssai">
        <label class="form-check-label" for="has_fssai">FSSAI No.</label>
      </div>
</div>
  </div>

  <!-- FSSAI No. and Checkbox -->
  <div class="row mb-3" id="fssai-field" style="display: block;">
  <div class="col-md-4">
    <label for="fssai_no" class="form-label">FSSAI No.</label>
    <input type="text" class="form-control" name="fssai_no" placeholder="FSSAI NO.">
  </div>
</div>


    <!-- Row 2: City, State, Pincode -->
    <div class="row mb-4">
    <div class="col-md-3">
      <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
      <textarea class="form-control" name="address" rows="1" required></textarea>
    </div>
    <div class="col-md-3">
      <label for="country" class="form-label">Select Country</label>
      <select class="form-select" name="country">
        <option selected>India</option>
      </select>
    </div>
    <div class="col-md-3">
    <label class="form-label">Select State</label>
    <select id="state-select" name="state" class="form-select">
      <option value="">-- Select State --</option>
      <option value="AndhraPradesh">Andhra Pradesh</option>
      <option value="ArunachalPradesh">Arunachal Pradesh</option>
      <option value="Assam">Assam</option>
      <option value="Bihar">Bihar</option>
      <option value="Chhattisgarh">Chhattisgarh</option>
      <option value="Goa">Goa</option>
      <option value="Gujarat">Gujarat</option>
      <option value="Haryana">Haryana</option>
      <option value="HimachalPradesh">Himachal Pradesh</option>
      <option value="Jharkhand">Jharkhand</option>
      <option value="Karnataka">Karnataka</option>
      <option value="Kerala">Kerala</option>
      <option value="MadhyaPradesh">Madhya Pradesh</option>
      <option value="Maharashtra">Maharashtra</option>
      <option value="Manipur">Manipur</option>
      <option value="Meghalaya">Meghalaya</option>
      <option value="Mizoram">Mizoram</option>
      <option value="Nagaland">Nagaland</option>
      <option value="Odisha">Odisha (Orissa)</option>
      <option value="Punjab">Punjab</option>
      <option value="Rajasthan">Rajasthan</option>
      <option value="Sikkim">Sikkim</option>
      <option value="TamilNadu">Tamil Nadu</option>
      <option value="Telangana">Telangana</option>
      <option value="Tripura">Tripura</option>
      <option value="UttarPradesh">Uttar Pradesh</option>
      <option value="Uttarakhand">Uttarakhand</option>
      <option value="WestBengal">West Bengal</option>
       </select>
    </div>
    
 <div class="col-md-3">
 <label class="form-label">Select City</label>
    <select id="city-select" name="city" class="form-select">
      <option value="">-- Select City --</option>
    </select>
    </div>
    </div>
    <div class="col-md-4">
      <label for="postal_code" class="form-label">ZIP/Postal Code</label>
      <input type="text" class="form-control" name="postal_code" placeholder="ZIP/Postal Code">
    </div>
    <!-- Row 4: Latitude & Longitude -->
    <div class="mb-3">
  <label class="form-label">Select Location on Map</label>
  <div id="map" style="height: 300px; width: 100%; border: 1px solid #ccc; z-index: 0; position: relative;"></div>
</div>
    <div class="row mb-3">
      <div class="col-md-6">
        <label for="latitude" class="form-label">Latitude (optional)</label>
        <input type="text" class="form-control" id="latitude" name="latitude" placeholder='e.g., "19.0760"'>
      </div>
      <div class="col-md-6">
        <label for="longitude" class="form-label">Longitude (optional)</label>
        <input type="text" class="form-control" id="longitude" name="longitude" placeholder='e.g., "72.8777"'>
      </div>
    </div>

    <!-- Row 5: Opening Time & Closing Time -->
    <div class="row mb-3">
      <div class="col-md-6">
        <label for="opening_time" class="form-label">Opening Time</label>
        <input type="time" class="form-control" id="opening_time" name="opening_time">
      </div>
      <div class="col-md-6">
        <label for="closing_time" class="form-label">Closing Time</label>
        <input type="time" class="form-control" id="closing_time" name="closing_time">
      </div>
    </div>
    <div class="row mb-4">
    <div class="col-md-3">
      <label for="ifsc" class="form-label">IFSC Code</label>
      <input type="text" class="form-control" name="ifsc" placeholder="Bank IFSC">
    </div>
    <div class="col-md-3">
      <label for="bank_name" class="form-label">Bank Name</label>
      <input type="text" class="form-control" name="bank_name" placeholder="Bank Name">
    </div>
    <div class="col-md-3">
      <label for="branch_name" class="form-label">Branch Name</label>
      <input type="text" class="form-control" name="branch_name" placeholder="Bank Branch">
    </div>
    <div class="col-md-3">
      <label for="account_no" class="form-label">Account No.</label>
      <input type="text" class="form-control" name="account_no" placeholder="Bank Ac No">
    </div>
  </div>
  <div class="row mb-4">
    <div class="col-md-3">
      <label for="account_holder" class="form-label">Account Holder Name</label>
      <input type="text" class="form-control" name="account_holder" placeholder="Account Holder Name">
    </div>
    <div class="col-md-3">
      <label for="swift_code" class="form-label">Swift Code</label>
      <input type="text" class="form-control" name="swift_code" placeholder="Swift Code">
    </div>
    <div class="col-md-3">
      <label for="outlet_size" class="form-label">Outlet Size (sq. ft.)</label>
      <input type="text" class="form-control" name="outlet_size" placeholder="Outlet Size (sq. ft.)">
    </div>
  </div>
    <!-- Submit Button -->
    <div class="text-center">
      <button type="submit" class="btn btn-primary">Submit</button>
    </div>

  </form>
</div>
           </div>
          </div>
        </div>
      </div>
    </div>





  </div>
  </div>

  <!-- column modal -->
    <div class="modal fade" id="importcolModal" tabindex="-1" aria-labelledby="columnsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content rounded-0">
      <div class="modal-header">
        <h5 class="modal-title" id="columnsModalLabel">Select Columns</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container">
          <div class="row">
            <!-- Column 1 -->
            <div class="col">
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Sr.No.</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">First Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Last Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Company Name</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Contact No.</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Whatsapp No.</button>
            </div>

            <!-- Column 2 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Email Id</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Telephone No.</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 f-bold d-flex justify-content-start px-3">GST Type</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">GSTIN</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">PAN No.</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Customer Type</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Bank Name</button>
            </div>

            <!-- Column 3 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Branch Name</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Bank Account No</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">IFSC Code</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Address Line 1</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Address Line 2</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Pin Code</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">DOB</button>
            </div>

            <!-- Column 4 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Opening Balance</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">CR/DR</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">City</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">State</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Country</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Created By</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Mobile No status</button>
            </div>

            <!-- Column 5 -->
            <div class="col">
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Customer Segment</button>
              <button class="btn btn-light w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3">Membership Type</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Status</button>
              <button class="btn btn-primary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" style="background-color: #1f95d3; color: white;">Actions</button>
              <button class="btn btn-secondary w-100 mb-2 border border-dark rounded-0 d-flex justify-content-start px-3" disabled>Restore visibility</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
   
  <!-- modal code -->
  <div class="modal fade" id="importModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header py-2">
        <h6 class="modal-title">Upload Sheet</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p class="mb-2">
          Download <a href="#" class="fw-semibold text-decoration-none" style="color: #1F95D3;">Demo</a> File.
        </p>

        <div class="input-group mb-3">
          <input type="text" class="form-control" readonly>
          <button class="border-0 px-4" style="background-color: #F4F5F8;">
            <i class="bi bi-clipboard fs-5"></i>
          </button>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-3">
          <button class="btn btn-warning text-white" style="background-color: #FFB822;">Verify</button>
          <button class="btn btn-light border" data-bs-dismiss="modal" style="background-color: #E4E6EF;">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

@include('includes.footer_script')
</body>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const latInput = document.getElementById("latitude");
  const lngInput = document.getElementById("longitude");

  // Default location (e.g., Mumbai)
  const defaultLat = latInput.value || 19.0760;
  const defaultLng = lngInput.value || 72.8777;

  const map = L.map("map").setView([defaultLat, defaultLng], 13);

  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "© OpenStreetMap contributors"
  }).addTo(map);

  const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

  // Update input fields when marker is dragged
  marker.on("dragend", function (e) {
    const position = marker.getLatLng();
    latInput.value = position.lat.toFixed(6);
    lngInput.value = position.lng.toFixed(6);
  });

  // Optional: move marker on map click
  map.on("click", function (e) {
    const lat = e.latlng.lat.toFixed(6);
    const lng = e.latlng.lng.toFixed(6);
    marker.setLatLng([lat, lng]);
    latInput.value = lat;
    lngInput.value = lng;
  });
});
</script>
<script>
  const stateCityMap = {
AndhraPradesh:['Visakhapatnam', 'Vijayawada', 'Guntur', 'Nellore', 'Kurnool', 'Rajahmundry', 'Tirupati', 'Kadapa', 'Kakinada', 'Anantapur', 'Eluru', 'Ongole', 'Chittoor', 'Machilipatnam', 'Srikakulam', 'Vizianagaram', 'Tenali', 'Adoni', 'Madanapalle', 'Nandyal', 'Proddatur', 'Hindupur', 'Bhimavaram', 'Gudivada', 'Tadepalligudem', 'Narasaraopet', 'Dharmavaram', 'Guntakal', 'Tadipatri', 'Bapatla', 'Samalkot', 'Amalapuram', 'Markapur', 'Jaggaiahpet', 'Tanuku', 'Ponnur', 'Chilakaluripet', 'Rayachoti', 'Rajampet', 'Palacole', 'Repalle', 'Jammalamadugu', 'Vinukonda', 'Mangalagiri'],
HimachalPradesh:['Shimla', 'Dharamshala', 'Mandi', 'Solan', 'Kullu', 'Chamba', 'Una', 'Hamirpur', 'Bilaspur', 'Kangra', 'Palampur', 'Nahan', 'Sundernagar'],	
Kerala:['Thiruvananthapuram', 'Kochi', 'Kozhikode', 'Kollam', 'Thrissur', 'Alappuzha', 'Kannur', 'Palakkad', 'Malappuram', 'Wayand', 'Kottayam', 'Idukki', 'Pathanamthitta', 'Kasargod', 'Ernakulam'],
MadhyaPradesh:['Indore', 'Bhopal', 'Jabalpur', 'Gwalior', 'Ujjain', 'Sagar', 'Ratlam', 'Rewa', 'Satna', 'Singrauli', 'Vidisha', 'Dewas', 'Chhindwara', 'Mandsaur', 'Morena', 'Sehore', 'Pithampur', 'Hoshangabad', 'Burhanpur', 'Khandwa', 'Narsinghpur', 'Neemuch'],
Maharashtra:['Mumbai', 'Pune', 'Nagpur', 'Nashik', 'Thane', 'Aurangabad', 'Solapur', 'Kalyan-Dombivli', 'Vasai-Virar', 'Kolhapur', 'Navi Mumbai', 'Ulhasnagar', 'Amravati', 'Nanded', 'Sangli-Miraj & Kupwad', 'Malegaon', 'Jalgaon', 'Akola', 'Bhusawal', 'Latur', 'Chandrapur', 'Jalna', 'Parbhani', 'Ahmednagar'],
Manipur:['Imphal', 'Thoubal', 'Lilong', 'Mayang Imphal', 'Kakching', 'Jiribam', 'Moreh', 'Bishnupur', 'Kangpokpi', 'Nongpok Sekmai'],	
Meghalaya:['Shillong', 'Tura', 'Jowai', 'Nongstoin'],
Mizoram:['Aizawl', 'Lunglei', 'Serchhip', 'Champhai', 'Kolasib', 'Mamit', 'Lawngtlai', 'Saitual', 'Siaha', 'Hnahthial', 'Khawzawl'],
Nagaland:['Kohima', 'Dimapur', 'Mokokchung', 'Tuensang', 'Wokha', 'Zunheboto', 'Mon', 'Phek', 'Longleng', 'Kiphire', 'Noklak'],
Odisha:['Cuttack', 'Bhubaneswar', 'Rourkela', 'Berhampur', 'Sambalpur', 'Puri', 'Balasore', 'Baripada', 'Bhadrak', 'Jharsuguda', 'Jajpur', 'Keonjhar', 'Koraput', 'Dhenkanal', 'Nabarangpur', 'Malkangiri', 'Sundargarh', 'Angul', 'Mayurbhanj'],
Rajasthan:['Jaipur', 'Jodhpur', 'Udaipur', 'Kota', 'Bikaner', 'Ajmer', 'Alwar', 'Bharatpur', 'Sikar', 'Bhilwara', 'Tonk', 'Chittorgarh', 'Barmer', 'Jhalawar', 'Pali', 'Dholpur', 'Hanumangarh', 'Sawai Madhopur', 'Rajsamand', 'Nagaur', 'Banswara', 'Dungarpur'],
Sikkim:['Gangtok', 'Namchi', 'Gyalshing', 'Mangan', 'Pakyong', 'Rangpo'],
TamilNadu:['Chennai', 'Coimbatore', 'Madurai', 'Tiruchirappalli', 'Salem', 'Erode', 'Tirunelveli', 'Vellore', 'Thanjavur', 'Dindigul', 'Thoothukudi', 'Nagercoil', 'Karur', 'Ranipet', 'Tiruppur', 'Nagapattinam', 'Cuddalore', 'Villupuram', 'Kanchipuram', 'Kumbakonam'],
Telangana:['Hyderabad', 'Warangal', 'Nizamabad', 'Karimnagar', 'Ramagundam', 'Khammam', 'Mahbubnagar', 'Nalgonda', 'Suryapet', 'Adilabad', 'Jagtial', 'Kamareddy', 'Mancherial', 'Medak', 'Nagarkurnool', 'Sangareddy', 'Vikarabad', 'Yadadri Bhuvanagiri'],	
Tripura:['Agartala', 'Udaipur', 'Dharmanagar', 'Kailashahar', 'Belonia', 'Ambassa', 'Dhalai', 'Teliamura'],
UttarPradesh:['Lucknow', 'Kanpur', 'Ghaziabad', 'Agra', 'Meerut', 'Varanasi', 'Allahabad (Prayagraj)', 'Bareilly', 'Aligarh', 'Moradabad', 'Saharanpur', 'Jhansi', 'Firozabad', 'Noida', 'Gorakhpur', 'Mathura', 'Muzaffarnagar', 'Shahjahanpur', 'Ayodhya', 'Rampur'],	
Uttarakhand:['Dehradun', 'Haridwar', 'Roorkee', 'Haldwani', 'Rishikesh', 'Nainital', 'Kashipur', 'Rudrapur', 'Pithoragarh', 'Almora', 'Bageshwar', 'Chamoli', 'Tehri', 'Pauri', 'Uttarkashi'],	
WestBengal:['Kolkata', 'Howrah', 'Durgapur', 'Asansol', 'Siliguri', 'Haldia', 'Malda', 'Bardhaman', 'Darjeeling', 'Kharagpur', 'Barrackpore', 'Jalpaiguri', 'Santipur', 'Balurghat', 'Krishnanagar', 'North 24 Parganas', 'South 24 Parganas', 'Diamond Harbour'],
Jharkhand:['Ranchi', 'Jamshedpur', 'Dhanbad', 'Bokaro Steel City', 'Deoghar', 'Hazaribagh', 'Giridih', 'Ramgarh', 'Medininagar', 'Phusro', 'Bharno', 'Chaibasa', 'Jamtara', 'Lohardaga', 'Madhupur', 'Manoharpur', 'Tatanagar'],	
Karnataka:['Bengaluru', 'Mysuru', 'Hubballi', 'Mangaluru', 'Belagavi', 'Davangere', 'Ballari', 'Vijayapura', 'Raichur', 'Shivamogga', 'Udupi', 'Bidar', 'Gulbarga', 'Dharwad', 'Kalaburagi', 'Kolar', 'Tumakuru', 'Chikkamagaluru', 'Hospet', 'Hassan', 'Mandya', 'Karwar', 'Shimoga'],
ArunachalPradesh:['Itanagar', 'Tawang', 'Pasighat', 'Ziro', 'Naharlagun', 'Bomdila', 'Changlang', 'Along (Aalo)', 'Khonsa', 'Seppa', 'Daporijo', 'Yingkiong', 'Tezu', 'Deomali'],
Chhattisgarh:['Raipur', 'Bhilai', 'Durg', 'Bilaspur', 'Korba', 'Raigarh', 'Rajnandgaon', 'Jagdalpur', 'Ambikapur', 'Dhamtari', 'Chirmiri', 'Mahasamund', 'Kanker', 'Durgukondal'],
Goa:['Panaji', 'Margao', 'Vasco da Gama', 'Mapusa', 'Ponda', 'Bicholim', 'Curchorem', 'Sanquelim', 'Valpoi', 'Canacona'],
Gujarat:['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Bhavnagar', 'Jamnagar', 'Gandhinagar', 'Junagadh', 'Anand', 'Navsari', 'Morbi', 'Nadiad', 'Mehsana', 'Bharuch', 'Porbandar', 'Gondal', 'Veraval', 'Godhra', 'Palanpur', 'Valsad'],
Bihar:['Patna', 'Gaya', 'Bhagalpur', 'Muzaffarpur', 'Darbhanga', 'Purnia', 'Ara', 'Begusarai', 'Katihar', 'Munger', 'Chhapra', 'Bettiah', 'Sasaram', 'Hajipur', 'Siwan', 'Motihari', 'Samastipur', 'Dehri', 'Jehanabad', 'Nawada'],
Assam:['Guwahati', 'Silchar', 'Dibrugarh', 'Jorhat', 'Nagaon', 'Tinsukia', 'Tezpur', 'Bongaigaon', 'Diphu', 'Karimganj', 'Golaghat', 'Sivasagar', 'Lakhimpur', 'North Lakhimpur', 'Barpeta', 'Dhubri', 'Goalpara', 'Hailakandi', 'Morigaon', 'Kokrajhar'],
Haryana: ['Gurugram', 'Faridabad', 'Panipat', 'Ambala', 'Yamunanagar', 'Rohtak', 'Hisar', 'Karnal', 'Sonipat', 'Panchkula', 'Bahadurgarh', 'Rewari', 'Sirsa', 'Jind', 'Bhiwani', 'Kaithal', 'Palwal', 'Kurukshetra', 'Jhajjar', 'Fatehabad', 'Charkhi Dadri', 'Mahendragarh', 'Nuh'],
Punjab: ['Amritsar', 'Ludhiana', 'Jalandhar', 'Patiala', 'Bathinda', 'Mohali', 'Hoshiarpur', 'Pathankot', 'Moga', 'Barnala', 'Firozpur', 'Kapurthala', 'Faridkot', 'Rupnagar', 'Sangrur', 'Khanna', 'Phagwara', 'Batala', 'Malerkotla', 'Tarn Taran', 'Fazilka', 'Gurdaspur', 'Nawanshahr', 'Muktsar']
  };

  document.getElementById('state-select').addEventListener('change', function () {
    const selectedState = this.value;
    const citySelect = document.getElementById('city-select');
    citySelect.innerHTML = '<option value="">-- Select City --</option>'; // Clear existing

    if (selectedState && stateCityMap[selectedState]) {
      stateCityMap[selectedState].forEach(function (city) {
        const option = document.createElement('option');
        option.value = city;
        option.text = city;
        citySelect.appendChild(option);
      });
    }
  });
  </script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('has_fssai');
    const fssaiField = document.getElementById('fssai-field');

    function toggleFssaiField() {
      fssaiField.style.display = checkbox.checked ? 'block' : 'none';
    }

    checkbox.addEventListener('change', toggleFssaiField);

    // Initial check on page load
    toggleFssaiField();
  });
</script>

</html>
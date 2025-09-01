
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Employee</title>
  @include('includes.header_script')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <div class="d-flex min-vh-100">

    <!--<div class="sidebar bg-primary d-flex flex-column position-fixed h-100 colapse_sidebar">-->
      @include('includes.sidebar')
  <!--</div>-->


    <div class="d-flex flex-column contect-area flex-grow-1 bg-danger w-100">
      @include('includes.header')

      <div class="sss d-flex flex-grow-1 w-100">
        <div class="main-content w-100">
          <div class="container-fluid pt-3">
            <div class="fixed-top-bar d-flex align-items-center">
              <span class="text-black fs-5 fw-medium"> New Employee </span>
              <div class="divider"></div>
              <i class="bi bi-house fs-5 text-dark"></i>
            </div>
           <div class="custom-wrapper-create-contact">
           @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
  @endif
  <form action="{{ route('employee_store') }}" method="POST">
  @csrf
    <div class="row mb-0">
      <div class="col-md-3 mb-3">
        <label>Name<span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" placeholder="Name" required/>
      </div>
       <div class="col-md-2 mb-3">
              <label class="form-label mb-0">Mobile No.<span class="text-danger">*</span></label>
              <div class="d-flex mobile-input-group">
                <div class="country-code">+91</div>
                <input  type="text" class="form-control mobile-input" name="mobile_no"  placeholder="Mobile No." maxlength="10" pattern="\d{10}" required />
              </div>
            </div>
      <div class="col-md-3 mb-3">
        <label>Email</label>
        <input type="email" class="form-control"name="email"  placeholder="Email" />
      </div>
      <div class="col-md-2 mb-3">
        <label>PAN No.</label>
        <input type="text" class="form-control"name="pan_no" maxlength="12" pattern="\d{12}" placeholder="PAN No." />
      </div>
      <!--<div class="col-md-2 mb-3">-->
      <!--  <label>Purchase Tax<span class="text-danger">*</span></label>-->
      <!--    <select class="form-select" name="purchase_tax">-->
      <!--      <option selected disabled>Select Purchase Tax</option>-->
      <!--      @foreach($purchaseTaxes as $tax)-->
      <!--        <option value="{{ $tax->id }}">{{ $tax->name }}</option>-->
      <!--      @endforeach-->
      <!--    </select>-->
      <!--</div>-->
      
      <div class="col-md-2 mb-3" id="groupSelectDiv" style="display: none;">
        <label>Select Group<span class="text-danger">*</span></label>
          <select class="form-select" name="group">
            <option value="" selected disabled hidden>Select Group</option>
              <option value="1">Salary Payable</option>
          </select>
      </div>
    </div>
    
    <div class="row mt-0">
      
<!-- <div class="col-md-3 mb-3">-->
<!--  <label>Employee Type<span class="text-danger">*</span></label>-->
<!--  <select name="user_type" id="employee_type_select" class="form-select select2" required>-->
<!--    <option value="" disabled selected>Select Type</option>-->
<!--    @foreach ($employeeTypes as $type)-->
<!--      <option value="{{ $type->role }}">{{ $type->role }}</option>-->
<!--    @endforeach-->
<!--    <option value="__add_new__">+ Add New Type</option>-->
<!--  </select>-->
<!--</div>-->

    <div class="row mt-0">
          <div class="col-md-12 d-flex mb-3">
            <div class="form-check me-4">
              <input class="form-check-input" type="checkbox" id="managerCheck" name="is_manager" value="1">
              <label class="form-check-label" for="managerCheck">Manager </label>
               <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-trigger="hover focus click" title="Select this if this is Franchise"></i>
            </div>
            <div class="form-check me-4">
              <input class="form-check-input" type="checkbox" id="deliveryUserCheck" name="is_delivery_user" value="1">
              <label class="form-check-label" for="deliveryUserCheck">Is Delivery User</label>
            </div>
            <div class="form-check me-4">
              <input class="form-check-input" type="checkbox" id="salaryAccountCheck" name="is_salary_account" value="1">
              <label class="form-check-label" for="salaryAccountCheck">Salary Account</label>
            </div>
          </div>
        </div>
     </div>

    <div class="row">
      <div class="col-md-4 mb-3">
        <label>Address</label>
        <input type="text" class="form-control" name="address"  placeholder="Address" />
      </div>
  <div class="col-md-2 mb-3">
  <label>Select Country<span class="text-danger"></span></label>
  <div class="input-group">
    <select class="form-select border-end-0" name="country">
      <option selected disabled>Select Country</option>
      <option>India</option>
    </select>
    <span class="input-group-text bg-white px-2 border-start-0">
      <i class="bi bi-x-lg fs-6"></i>
    </span>
  </div>
</div>

<div class="col-md-2 mb-3">
  <label>Select State<span class="text-danger"></span></label>
  <div class="input-group">
    <select id="state-select" class="form-select border-end-0" name="state">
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
    <span class="input-group-text bg-white px-2 border-start-0">
      <i class="bi bi-x-lg fs-6"></i>
    </span>
  </div>
</div>

<div class="col-md-2 mb-3">
  <label>Select City<span class="text-danger"></span></label>
  <div class="input-group">
    <select id="city-select" class="form-select border-end-0" name="city">
      <option selected disabled>Select City</option>
      <option>Mohali</option>
    </select>
    <span class="input-group-text bg-white px-2 border-start-0">
      <i class="bi bi-x-lg fs-6"></i>
    </span>
  </div>
</div>

       <div class="col-md-2 mb-3">
        <label>Zip/Postal Code</label>
        <input type="text" class="form-control" name="zip_code" placeholder="Zip/Postal Code" />
      </div>
    </div>

    <div class="row">
      
      <div class="col-md-2 mb-3">
        <label>Bank Name</label>
        <input type="text" name="bank_name" class="form-control" placeholder="Bank Name" />
      </div>
      <div class="col-md-2 mb-3">
        <label>Branch Name</label>
        <input type="text" name="branch_name" class="form-control" placeholder="Branch Name" />
      </div>
      <div class="col-md-2 mb-3">
        <label>Account No.</label>
        <input type="text" name="account_no" class="form-control" placeholder="Account No." />
      </div>
       <div class="col-md-2 mb-3">
        <label>IFSC Code</label>
        <input type="text" name="ifsc_code" class="form-control" placeholder="IFSC Code" />
      </div>
      <div class="col-md-2 mb-3">
        <label>Account Holder Name</label>
        <input type="text" name="account_holder_name" class="form-control" placeholder="Account Holder Name" />
      </div>
      <div class="col-md-2 mb-3">
        <label>Swift Code</label>
        <input type="text" name="swift_code" class="form-control" placeholder="Swift Code" />
      </div>
    </div>

    <div class="row">
      
      <div class="col-md-2 mb-3">
        <label>Wages</label>
        <input type="text" name="wages" class="form-control" placeholder="Wages" />
      </div>
      <div class="col-md-2 mb-3">
        <label>Commission (%)</label>
        <input type="text" name="commission_percent" class="form-control" placeholder="Commission (%)" />
      </div>
       <div class="col-md-2 mb-3">
        <label>Extra Wages</label>
        <input type="text" name="extra_wages" class="form-control" placeholder="Extra Wages" />
      </div>
       <div class="col-md-2 mb-3">
        <label>Target</label>
        <input type="text" name="target" class="form-control" placeholder="Target" />
      </div>
    </div>



    <!--<div class="mb-3">-->
    <!--  <a href="#" class="text-primary tablea">Add Authentication Details</a>-->
    <!--</div>-->

    <div class="d-flex justify-content-end">
      <button type="button" class="btn btn-light me-2">Close</button>
      <button type="submit" class="btn btn-primary">Save</button>
    </div>
  </form>
</div>

        
       
          </div>
        </div>
      </div>
    </div>





  </div>
  </div>
  <!-- Modal -->
<div class="modal fade" id="addEmployeeTypeModal" tabindex="-1" aria-labelledby="employeeTypeModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="addEmployeeTypeForm">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="employeeTypeModalLabel">Add New Employee Type</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="text" name="role" id="newEmployeeTypeInput" class="form-control" placeholder="Enter Employee Type" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Type</button>
        </div>
      </div>
    </form>
  </div>
</div>

@include('includes.footer_script')
</body>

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
  const input = document.getElementById('user_type_input');
  const suggestions = document.getElementById('employee-type-suggestions');

  input.addEventListener('keyup', function () {
    const query = input.value.trim();
    suggestions.innerHTML = '';
    suggestions.style.display = 'none';

    if (query.length === 0) return;

    fetch(`/get-employee-types?q=${encodeURIComponent(query)}`)
      .then(response => response.json())
      .then(data => {
        if (data.length > 0) {
          data.forEach(item => {
            const li = document.createElement('li');
            li.className = 'list-group-item list-group-item-action';
            li.textContent = item;
            li.addEventListener('click', () => {
              input.value = item;
              suggestions.innerHTML = '';
              suggestions.style.display = 'none';
            });
            suggestions.appendChild(li);
          });
          suggestions.style.display = 'block';
        }
      });
  });

  // Hide suggestions on outside click
  document.addEventListener('click', function (e) {
    if (!suggestions.contains(e.target) && e.target !== input) {
      suggestions.style.display = 'none';
    }
  });
});
</script>
<script>
$(document).ready(function () {
  // Initialize Select2 with custom add logic
  $('#employee_type_select').select2({
    placeholder: "Select or Add Employee Type",
    width: '100%',
    tags: true,
    createTag: function (params) {
      const term = $.trim(params.term).toLowerCase();
      if (term === '') return null;

      // Check if term already exists
      let exists = false;
      $('#employee_type_select option').each(function () {
        if ($(this).text().toLowerCase() === term) {
          exists = true;
          return false;
        }
      });

      if (exists) return null;

      return {
        id: '__add__:' + params.term,
        text: '+ Add "' + params.term + '"',
        newOption: true
      };
    },
    templateResult: function (data) {
      if (data.newOption) {
        return $('<span><i class="bi bi-plus-circle me-2"></i>' + data.text + '</span>');
      }
      return data.text;
    },
    language: {
      noResults: function (params) {
        const term = params.term || '';
        let exists = false;

        $('#employee_type_select option').each(function () {
          if ($(this).text().toLowerCase() === term.toLowerCase()) {
            exists = true;
            return false;
          }
        });

        if (exists || term.trim() === '') {
          return 'No results found';
        }

        return `<button class="btn btn-sm btn-outline-primary w-100 mt-1" id="add-new-btn">+ Add "${term}"</button>`;
      }
    },
    escapeMarkup: function (markup) {
      return markup; // Allow HTML rendering
    }
  });

  // Handle selection of "+ Add ..." from dropdown
  $('#employee_type_select').on('select2:select', function (e) {
    const selectedId = e.params.data.id;

    if (selectedId.startsWith('__add__:')) {
      const newType = selectedId.replace('__add__:', '');
      $('#employee_type_select').val(null).trigger('change');
      $('#addEmployeeTypeModal').modal('show');
      $('#newEmployeeTypeInput').val(newType).focus();
    }
  });

  // Handle click on "+ Add ..." from 'no results' message
  $(document).on('click', '#add-new-btn', function () {
    const term = $(this).text().replace('+ Add "', '').replace('"', '');
    $('#employee_type_select').val(null).trigger('change');
    $('#addEmployeeTypeModal').modal('show');
    $('#newEmployeeTypeInput').val(term).focus();
  });

  // Handle form submit inside modal
  $('#addEmployeeTypeForm').submit(function (e) {
    e.preventDefault();
    const newType = $('#newEmployeeTypeInput').val().trim();

    if (!newType) return;

    $.ajax({
      url: '{{ route("employee_addType") }}',
      method: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        role: newType
      },
      success: function (res) {
        if (res.success) {
          const newOption = new Option(res.role, res.role, true, true);
          $('#employee_type_select').append(newOption).trigger('change');
          $('#addEmployeeTypeModal').modal('hide');
          $('#newEmployeeTypeInput').val('');
        } else {
          alert('Error: ' + (res.message || 'Unable to add type.'));
        }
      },
      error: function () {
        alert('Server error while adding type.');
      }
    });
  });
});

// show title on manager icon
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
      new bootstrap.Tooltip(tooltipTriggerEl);
    });
  });
  
  // show group div when checked
 document.addEventListener('DOMContentLoaded', function () {
  const managerCheckbox = document.getElementById('managerCheck');
  const salaryAccountCheckbox = document.getElementById('salaryAccountCheck');
  const groupSelectDiv = document.getElementById('groupSelectDiv');

  managerCheckbox.addEventListener('change', function () {
    salaryAccountCheckbox.checked = managerCheckbox.checked;
    toggleGroupSelect(); // update visibility
  });

  salaryAccountCheckbox.addEventListener('change', toggleGroupSelect);

  function toggleGroupSelect() {
    if (managerCheckbox.checked || salaryAccountCheckbox.checked) {
      groupSelectDiv.style.display = 'block';
    } else {
      groupSelectDiv.style.display = 'none';
    }
  }

  toggleGroupSelect();
});

</script>



</html>